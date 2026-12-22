<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Timebox;
use RuntimeException;
use Throwable;

class LoginPasswordGuardService
{
    public const STATUS_AUTHENTICATED = 'authenticated';

    public const STATUS_INVALID_CREDENTIALS = 'invalid_credentials';

    public const STATUS_ENCRYPTION_ERROR = 'encryption_error';

    public const GENERIC_INVALID_MESSAGE = 'Username dan Password yang dimasukkan tidak sesuai';

    public const ENCRYPTION_ERROR_MESSAGE = 'Terjadi masalah pada sistem enkripsi akun Anda. Silakan hubungi Pusat Bantuan WEBPKL untuk mendapatkan bantuan pemulihan akun.';

    private const TIMEBOX_MICROSECONDS = 200000;

    private const MAX_ARGON2_MEMORY_KB = 524288;

    private const MAX_ARGON2_TIME_COST = 64;

    private const MAX_ARGON2_THREADS = 16;

    // Hash Bcrypt valid (bukan kredensial asli) untuk penyamaan beban komputasi & timing check
    private const DUMMY_BCRYPT_HASH_R12 = '$2y$12$R9h/cIPz0gi.URNNX3kh2OPST9/PgBkqquzi.Ss7KIUgO2t0jWMUW';

    private const DUMMY_BCRYPT_HASH_R04 = '$2y$04$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';

    /**
     * Memeriksa format hash kata sandi sebelum proses verifikasi dilakukan.
     * Hanya menerima format hash Bcrypt ($2y$, $2a$, $2b$) dan Argon2 ($argon2i$, $argon2id$) yang valid.
     * Mengembalikan null untuk plaintext, string kosong, hash rusak/terpotong, atau algoritma yang tidak dikenali.
     */
    public function detectSupportedAlgorithm(?string $storedPassword): ?string
    {
        if (! is_string($storedPassword) || $storedPassword === '' || trim($storedPassword) !== $storedPassword) {
            return null;
        }

        if (preg_match('/^\$2([ayb])\$\d{2}\$/', $storedPassword, $bcryptPrefix) === 1) {
            if (preg_match('/^\$2[ayb]\$(0[4-9]|[12]\d|3[01])\$[.\/0-9A-Za-z]{53}$/', $storedPassword) !== 1) {
                return null;
            }

            if ($bcryptPrefix[1] === 'y') {
                $info = password_get_info($storedPassword);
                if (($info['algoName'] ?? 'unknown') !== 'bcrypt') {
                    return null;
                }

                return 'bcrypt';
            }

            return 'bcrypt_compat';
        }

        if (preg_match('/^\$argon2(id|i)\$(?:v=\d+\$)?m=\d+,t=\d+,p=\d+\$[A-Za-z0-9+\/]{11,}=*\$[A-Za-z0-9+\/]{16,}=*$/', $storedPassword, $argonMatch) === 1) {
            $expectedAlgo = $argonMatch[1] === 'id' ? 'argon2id' : 'argon2i';
            $info = password_get_info($storedPassword);

            if (($info['algoName'] ?? 'unknown') !== $expectedAlgo) {
                return null;
            }

            $options = is_array($info['options'] ?? null) ? $info['options'] : [];
            $memoryCost = (int) ($options['memory_cost'] ?? 0);
            $timeCost = (int) ($options['time_cost'] ?? 0);
            $threads = (int) ($options['threads'] ?? 0);

            if (
                $memoryCost < 8
                || $memoryCost > self::MAX_ARGON2_MEMORY_KB
                || $timeCost < 1
                || $timeCost > self::MAX_ARGON2_TIME_COST
                || $threads < 1
                || $threads > self::MAX_ARGON2_THREADS
            ) {
                return null;
            }

            return $expectedAlgo;
        }

        return null;
    }

    /**
     * Menjalankan proses autentikasi login WebPKL dengan pra-pemeriksaan format hash dan penanganan exception yang aman.
     * Tidak pernah mengubah kata sandi akun, tidak menerima plaintext, dan menyamakan respons/timing untuk username tak dikenal.
     *
     * @return array{status: string, user: User|null}
     */
    public function attemptLogin(string $nip, string $plainPassword): array
    {
        $user = User::query()->where('nip', $nip)->first();

        if (! $user instanceof User) {
            $this->runConstantTimeDummyCheck($plainPassword);

            return [
                'status' => self::STATUS_INVALID_CREDENTIALS,
                'user' => null,
            ];
        }

        $rawPassword = $user->getAuthPassword();
        $algorithm = $this->detectSupportedAlgorithm(is_string($rawPassword) ? $rawPassword : null);

        if ($algorithm === null) {
            Log::warning('Autentikasi login dihentikan sebelum verifikasi karena format enkripsi kata sandi tidak valid.', [
                'user_id' => $user->id,
            ]);

            $this->runConstantTimeDummyCheck($plainPassword);

            return [
                'status' => self::STATUS_ENCRYPTION_ERROR,
                'user' => null,
            ];
        }

        try {
            if ($algorithm === 'bcrypt') {
                if (Auth::attempt(['nip' => $nip, 'password' => $plainPassword])) {
                    $authenticated = Auth::user();

                    return [
                        'status' => self::STATUS_AUTHENTICATED,
                        'user' => $authenticated instanceof User ? $authenticated : $user,
                    ];
                }

                return [
                    'status' => self::STATUS_INVALID_CREDENTIALS,
                    'user' => null,
                ];
            }

            $verified = (new Timebox())->call(function (Timebox $timebox) use ($algorithm, $plainPassword, $rawPassword): bool {
                $isValid = $this->verifySupportedAlternativeHash($algorithm, $plainPassword, (string) $rawPassword);
                if ($isValid) {
                    $timebox->returnEarly();
                }

                return $isValid;
            }, self::TIMEBOX_MICROSECONDS);

            if ($verified) {
                Auth::login($user);

                return [
                    'status' => self::STATUS_AUTHENTICATED,
                    'user' => Auth::user() instanceof User ? Auth::user() : $user,
                ];
            }

            return [
                'status' => self::STATUS_INVALID_CREDENTIALS,
                'user' => null,
            ];
        } catch (RuntimeException|Throwable $exception) {
            if (Auth::guard('web')->check()) {
                Auth::guard('web')->logout();
            }

            Log::warning('Kegagalan verifikasi enkripsi kata sandi saat login.', [
                'user_id' => $user->id,
                'exception_class' => $exception::class,
            ]);

            $this->runConstantTimeDummyCheck($plainPassword);

            return [
                'status' => self::STATUS_ENCRYPTION_ERROR,
                'user' => null,
            ];
        }
    }

    /**
     * Memverifikasi kredensial login tanpa langsung membuat sesi terautentikasi penuh.
     * Digunakan agar akun dengan 2FA aktif wajib menyelesaikan tantangan OTP terlebih dahulu.
     *
     * @return array{status: string, user: User|null}
     */
    public function verifyCredentialsWithoutLogin(string $nip, string $plainPassword): array
    {
        $user = User::query()->where('nip', $nip)->first();

        if (! $user instanceof User) {
            $this->runConstantTimeDummyCheck($plainPassword);

            return [
                'status' => self::STATUS_INVALID_CREDENTIALS,
                'user' => null,
            ];
        }

        $rawPassword = $user->getAuthPassword();
        $algorithm = $this->detectSupportedAlgorithm(is_string($rawPassword) ? $rawPassword : null);

        if ($algorithm === null) {
            Log::warning('Autentikasi login dihentikan sebelum verifikasi karena format enkripsi kata sandi tidak valid.', [
                'user_id' => $user->id,
            ]);

            $this->runConstantTimeDummyCheck($plainPassword);

            return [
                'status' => self::STATUS_ENCRYPTION_ERROR,
                'user' => null,
            ];
        }

        try {
            $verified = (new Timebox())->call(function (Timebox $timebox) use ($algorithm, $user, $plainPassword, $rawPassword): bool {
                $isValid = $algorithm === 'bcrypt'
                    ? (bool) Auth::guard('web')->getProvider()->validateCredentials($user, ['password' => $plainPassword])
                    : $this->verifySupportedAlternativeHash($algorithm, $plainPassword, (string) $rawPassword);

                if ($isValid) {
                    $timebox->returnEarly();
                }

                return $isValid;
            }, self::TIMEBOX_MICROSECONDS);

            if ($verified) {
                return [
                    'status' => self::STATUS_AUTHENTICATED,
                    'user' => $user,
                ];
            }

            return [
                'status' => self::STATUS_INVALID_CREDENTIALS,
                'user' => null,
            ];
        } catch (RuntimeException|Throwable $exception) {
            Log::warning('Kegagalan verifikasi enkripsi kata sandi saat login.', [
                'user_id' => $user->id,
                'exception_class' => $exception::class,
            ]);

            $this->runConstantTimeDummyCheck($plainPassword);

            return [
                'status' => self::STATUS_ENCRYPTION_ERROR,
                'user' => null,
            ];
        }
    }

    /**
     * Memverifikasi password ulang untuk aksi sensitif (aktivasi/nonaktif 2FA) dengan proteksi format hash yang sama.
     */
    public function verifyPasswordForUser(User $user, string $plainPassword): bool
    {
        $rawPassword = $user->getAuthPassword();
        $algorithm = $this->detectSupportedAlgorithm(is_string($rawPassword) ? $rawPassword : null);
        if ($algorithm === null) {
            $this->runConstantTimeDummyCheck($plainPassword);

            return false;
        }

        try {
            return (new Timebox())->call(function (Timebox $timebox) use ($algorithm, $plainPassword, $rawPassword): bool {
                $isValid = $algorithm === 'bcrypt'
                    ? (bool) Hash::driver('bcrypt')->check($plainPassword, (string) $rawPassword)
                    : $this->verifySupportedAlternativeHash($algorithm, $plainPassword, (string) $rawPassword);

                if ($isValid) {
                    $timebox->returnEarly();
                }

                return $isValid;
            }, self::TIMEBOX_MICROSECONDS);
        } catch (RuntimeException|Throwable) {
            return false;
        }
    }

    private function verifySupportedAlternativeHash(string $algorithm, string $plainPassword, string $storedHash): bool
    {
        return match ($algorithm) {
            'argon2id' => (bool) Hash::driver('argon2id')->check($plainPassword, $storedHash),
            'argon2i' => (bool) Hash::driver('argon')->check($plainPassword, $storedHash),
            'bcrypt_compat' => password_verify($plainPassword, $storedHash),
            default => false,
        };
    }

    private function runConstantTimeDummyCheck(string $plainPassword): void
    {
        (new Timebox())->call(function () use ($plainPassword): void {
            $rounds = (int) config('hashing.bcrypt.rounds', 12);
            $dummyHash = $rounds <= 6 ? self::DUMMY_BCRYPT_HASH_R04 : self::DUMMY_BCRYPT_HASH_R12;

            try {
                Hash::driver('bcrypt')->check($plainPassword !== '' ? $plainPassword : 'invalid', $dummyHash);
            } catch (Throwable) {
                // Abaikan bila driver bcrypt dimock/gagal pada kondisi pengujian
            }
        }, self::TIMEBOX_MICROSECONDS);
    }
}
