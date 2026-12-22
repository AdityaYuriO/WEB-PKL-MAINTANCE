<?php

namespace App\Services;

use App\Models\Kelas;
use App\Models\Konke;
use App\Models\StudentRegistrationLink;
use App\Models\StudentRegistrationUsage;
use App\Models\tahunAjaran;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Timebox;
use RuntimeException;

class StudentRegistrationLinkService
{
    private const TOKEN_ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    private const TOKEN_LENGTH = 16;

    private const MIN_RESPONSE_US = 150000;

    public function generateSecureSlug(): string
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $slug = bin2hex(random_bytes(16));
            if (! StudentRegistrationLink::withTrashed()->where('slug', $slug)->exists()) {
                return $slug;
            }
        }

        return Str::lower(bin2hex(random_bytes(20)));
    }

    public function generateSecureToken(int $length = self::TOKEN_LENGTH): string
    {
        $alphabetLength = strlen(self::TOKEN_ALPHABET);
        $raw = '';
        for ($i = 0; $i < $length; $i++) {
            $raw .= self::TOKEN_ALPHABET[random_int(0, $alphabetLength - 1)];
        }

        if ($length === 16) {
            return substr($raw, 0, 4).'-'.substr($raw, 4, 4).'-'.substr($raw, 8, 4).'-'.substr($raw, 12, 4);
        }

        return $raw;
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{link: StudentRegistrationLink, plain_token: string}
     */
    public function createLink(array $data, User $actor): array
    {
        $plainToken = trim((string) ($data['token'] ?? ''));
        if ($plainToken === '') {
            $plainToken = $this->generateSecureToken();
        }

        $link = DB::transaction(function () use ($data, $actor, $plainToken): StudentRegistrationLink {
            return StudentRegistrationLink::query()->create([
                'label' => trim((string) $data['label']),
                'slug' => $this->generateSecureSlug(),
                'token_hash' => Hash::make($plainToken),
                'token_encrypted' => Crypt::encryptString($plainToken),
                'max_uses' => (int) $data['max_uses'],
                'used_count' => 0,
                'expires_at' => Carbon::parse((string) $data['expires_at']),
                'is_active' => (bool) ($data['is_active'] ?? true),
                'created_by' => $actor->id,
                'updated_by' => $actor->id,
            ]);
        });

        return [
            'link' => $link,
            'plain_token' => $plainToken,
        ];
    }

    public function revealToken(StudentRegistrationLink $link): ?string
    {
        if (! is_string($link->token_encrypted) || $link->token_encrypted === '') {
            return null;
        }

        try {
            return Crypt::decryptString($link->token_encrypted);
        } catch (\Throwable) {
            return null;
        }
    }

    public function toggleStatus(StudentRegistrationLink $link, User $actor): StudentRegistrationLink
    {
        return DB::transaction(function () use ($link, $actor): StudentRegistrationLink {
            $locked = StudentRegistrationLink::query()
                ->whereKey($link->id)
                ->lockForUpdate()
                ->firstOrFail();

            $locked->is_active = ! $locked->is_active;
            $locked->updated_by = $actor->id;
            $locked->save();

            return $locked->fresh();
        });
    }

    public function deleteLink(StudentRegistrationLink $link): void
    {
        DB::transaction(function () use ($link): void {
            $locked = StudentRegistrationLink::query()
                ->whereKey($link->id)
                ->lockForUpdate()
                ->first();

            if (! $locked instanceof StudentRegistrationLink) {
                return;
            }

            $locked->is_active = false;
            $locked->save();
            $locked->delete();
        });
    }

    /**
     * Memproses pendaftaran publik siswa secara atomik dengan penguncian kuota & transaksi database.
     *
     * @param  array<string, mixed>  $data
     * @return array{ok: bool, status?: string, field_errors?: array<string, string>, user?: User}
     */
    public function registerStudent(string $slug, array $data, ?string $ipAddress = null): array
    {
        return (new Timebox())->call(function () use ($slug, $data, $ipAddress): array {
            $submittedToken = trim((string) ($data['token'] ?? ''));
            $nip = trim((string) ($data['nip'] ?? ''));
            $email = strtolower(trim((string) ($data['email'] ?? '')));
            $name = trim((string) ($data['name'] ?? ''));
            $konkeId = (int) ($data['konke_id'] ?? 0);
            $kelasId = (int) ($data['kelas_id'] ?? 0);
            $tahunAjaranId = (int) ($data['tahun_ajaran_id'] ?? 0);
            $password = (string) ($data['password'] ?? '');

            try {
                return DB::transaction(function () use (
                    $slug,
                    $submittedToken,
                    $nip,
                    $email,
                    $name,
                    $konkeId,
                    $kelasId,
                    $tahunAjaranId,
                    $password,
                    $ipAddress
                ): array {
                    $link = StudentRegistrationLink::query()
                        ->where('slug', $slug)
                        ->lockForUpdate()
                        ->first();

                    if (! $link instanceof StudentRegistrationLink) {
                        $this->runDummyTokenCheck($submittedToken);

                        return ['ok' => false, 'status' => 'not_found'];
                    }

                    $statusKey = $link->statusKey();
                    if ($statusKey !== 'active') {
                        $this->runDummyTokenCheck($submittedToken);

                        return ['ok' => false, 'status' => $statusKey];
                    }

                    if ($submittedToken === '' || ! Hash::check($submittedToken, (string) $link->token_hash)) {
                        return [
                            'ok' => false,
                            'status' => 'invalid_token',
                            'field_errors' => [
                                'token' => 'Token pendaftaran tidak valid untuk tautan ini.',
                            ],
                        ];
                    }

                    $konke = Konke::query()->find($konkeId);
                    $kelas = Kelas::query()->find($kelasId);
                    $tahunAjaranRow = tahunAjaran::query()->find($tahunAjaranId);

                    if (! $konke instanceof Konke) {
                        return [
                            'ok' => false,
                            'status' => 'validation',
                            'field_errors' => ['konke_id' => 'Konsentrasi keahlian tidak ditemukan.'],
                        ];
                    }

                    if (! $kelas instanceof Kelas || (int) $kelas->konke_id !== (int) $konke->id) {
                        return [
                            'ok' => false,
                            'status' => 'validation',
                            'field_errors' => ['kelas_id' => 'Kelas tidak sesuai dengan konsentrasi keahlian yang dipilih.'],
                        ];
                    }

                    if (! $tahunAjaranRow instanceof tahunAjaran) {
                        return [
                            'ok' => false,
                            'status' => 'validation',
                            'field_errors' => ['tahun_ajaran_id' => 'Tahun ajaran tidak ditemukan.'],
                        ];
                    }

                    $fieldErrors = [];
                    if ($this->nipAlreadyExists($nip)) {
                        $fieldErrors['nip'] = 'NIP/NIS tidak dapat digunakan atau sudah terdaftar.';
                    }
                    if ($this->emailAlreadyExists($email)) {
                        $fieldErrors['email'] = 'Email tidak dapat digunakan atau sudah terdaftar.';
                    }
                    if ($fieldErrors !== []) {
                        return [
                            'ok' => false,
                            'status' => 'validation',
                            'field_errors' => $fieldErrors,
                        ];
                    }

                    // Kurangi kuota secara atomik di tingkat database agar aman dari race condition
                    $incremented = DB::table('student_registration_links')
                        ->where('id', $link->id)
                        ->whereNull('deleted_at')
                        ->where('is_active', true)
                        ->where('expires_at', '>=', now())
                        ->whereColumn('used_count', '<', 'max_uses')
                        ->increment('used_count', 1, ['updated_at' => now()]);

                    if ($incremented !== 1) {
                        return ['ok' => false, 'status' => 'quota_full'];
                    }

                    // Buat akun siswa baru dengan role & status dikunci di sisi server (anti privilege escalation)
                    $user = new User();
                    $user->forceFill([
                        'name' => $name,
                        'nip' => $nip,
                        'email' => $email,
                        'password' => Hash::make($password),
                        'role' => 'siswa',
                        'status' => 'aktif',
                        'kelas_id' => (int) $kelas->id,
                        'konke_id' => (int) $konke->id,
                        'tahun_ajaran' => (string) $tahunAjaranRow->tahun_ajaran,
                    ]);
                    $user->save();

                    StudentRegistrationUsage::query()->create([
                        'registration_link_id' => $link->id,
                        'user_id' => $user->id,
                        'registered_at' => now(),
                        'ip_address' => $ipAddress ? substr($ipAddress, 0, 45) : null,
                    ]);

                    return [
                        'ok' => true,
                        'user' => $user,
                    ];
                });
            } catch (QueryException $e) {
                $sqlState = (string) ($e->errorInfo[0] ?? '');
                $driverCode = (int) ($e->errorInfo[1] ?? 0);
                if ($sqlState === '23000' || $driverCode === 1062 || $driverCode === 19) {
                    return [
                        'ok' => false,
                        'status' => 'validation',
                        'field_errors' => [
                            'nip' => 'NIP/NIS atau email tidak dapat digunakan atau sudah terdaftar.',
                        ],
                    ];
                }

                throw new RuntimeException('Gagal memproses pendaftaran siswa.', 0, $e);
            }
        }, self::MIN_RESPONSE_US);
    }

    private function nipAlreadyExists(string $nip): bool
    {
        if (DB::table('users')->where('nip', $nip)->exists()) {
            return true;
        }

        if (Schema::hasTable('data_pribadis') && Schema::hasColumn('data_pribadis', 'nip')) {
            return DB::table('data_pribadis')->where('nip', $nip)->exists();
        }

        return false;
    }

    private function emailAlreadyExists(string $email): bool
    {
        if (DB::table('users')->where('email', $email)->exists()) {
            return true;
        }

        if (Schema::hasTable('data_pribadis') && Schema::hasColumn('data_pribadis', 'email')) {
            return DB::table('data_pribadis')->where('email', $email)->exists();
        }

        return false;
    }

    private function runDummyTokenCheck(string $submittedToken): void
    {
        $dummy = Hash::make('srl-dummy-shield-value');
        Hash::check($submittedToken, $dummy);
    }
}
