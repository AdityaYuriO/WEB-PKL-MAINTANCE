<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\User;
use App\Services\RateHubClient;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Throwable;

class RateHubRatingController extends Controller
{
    /**
     * Validate and forward a student rating from the RateHub widget using Laravel session identity.
     */
    public function store(Request $request, RateHubClient $rateHub): JsonResponse
    {
        $user = $request->user();

        if (! $user instanceof User) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan login terlebih dahulu.',
            ], 401);
        }

        if ($user->role !== 'siswa') {
            return response()->json([
                'success' => false,
                'message' => 'Hanya akun siswa yang diperbolehkan mengirim rating.',
            ], 403);
        }

        $validated = $request->validate([
            'website_appearance_rating' => ['required', 'integer', 'between:1,5'],
            'website_performance_rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:1000'],
        ], [
            'website_appearance_rating.required' => 'Rating Tampilan Web wajib diisi.',
            'website_appearance_rating.integer' => 'Rating Tampilan Web harus berupa bilangan bulat 1 sampai 5.',
            'website_appearance_rating.between' => 'Rating Tampilan Web harus berada dalam rentang 1 sampai 5.',
            'website_performance_rating.required' => 'Rating Performa Web wajib diisi.',
            'website_performance_rating.integer' => 'Rating Performa Web harus berupa bilangan bulat 1 sampai 5.',
            'website_performance_rating.between' => 'Rating Performa Web harus berada dalam rentang 1 sampai 5.',
            'comment.string' => 'Komentar harus berupa teks.',
            'comment.max' => 'Komentar maksimal 1000 karakter.',
        ]);

        // Ambil identitas siswa langsung dari database berdasarkan user ID pada session Laravel
        $student = User::with(['kelas', 'konke', 'dataPribadi.kelas', 'dataPribadi.konkes'])->find($user->id);
        if (! $student || $student->role !== 'siswa') {
            return response()->json([
                'success' => false,
                'message' => 'Data akun siswa tidak valid.',
            ], 403);
        }

        $userName = $this->resolveStudentName($student);
        $userClass = $this->resolveStudentClass($student);

        $rawComment = trim((string) ($validated['comment'] ?? ''));
        $comment = $rawComment !== '' ? $rawComment : null;

        try {
            $response = $rateHub->submitRating(
                userName: $userName,
                userClass: $userClass,
                appearanceRating: (int) $validated['website_appearance_rating'],
                performanceRating: (int) $validated['website_performance_rating'],
                comment: $comment,
            );
        } catch (ConnectionException $e) {
            Log::warning('RateHub API unreachable while submitting rating.', [
                'user_id' => $student->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Layanan rating sedang tidak dapat dihubungi. Silakan coba lagi nanti.',
            ], 503);
        } catch (RuntimeException $e) {
            Log::error('RateHub configuration incomplete.', [
                'user_id' => $student->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Konfigurasi layanan rating belum lengkap.',
            ], 500);
        } catch (Throwable $e) {
            Log::error('Failed to forward rating to RateHub.', [
                'user_id' => $student->id,
                'error' => $e->getMessage(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat mengirim penilaian.',
            ], 500);
        }

        $payload = $response->json();

        if (! is_array($payload)) {
            $status = $response->status();

            return response()->json([
                'success' => false,
                'message' => $response->successful()
                    ? 'Respons layanan rating tidak valid.'
                    : 'Gagal mengirim penilaian ke RateHub.',
            ], $status >= 400 ? $status : 502);
        }

        if ($response->failed() && isset($payload['error']['fields']) && is_array($payload['error']['fields'])) {
            $firstFieldError = reset($payload['error']['fields']);
            if (is_string($firstFieldError) && $firstFieldError !== '') {
                $payload['message'] = $firstFieldError;
            }
        }

        return response()->json($payload, $response->status());
    }

    private function resolveStudentName(User $student): ?string
    {
        $rawName = $student->name ?: ($student->dataPribadi?->name ?? '');
        $normalized = preg_replace('/\s+/', ' ', trim((string) $rawName)) ?? '';

        if ($normalized === '') {
            return null;
        }

        return mb_substr($normalized, 0, 100);
    }

    private function resolveStudentClass(User $student): ?string
    {
        $kelas = $student->kelas ?? $student->dataPribadi?->kelas;

        if (! $kelas) {
            $riwayat = DB::table('riwayat_kelas')
                ->where('user_id', $student->id)
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first(['kelas_baru_id', 'kelas_lama_id']);

            $riwayatKelasId = $riwayat ? ($riwayat->kelas_baru_id ?: $riwayat->kelas_lama_id) : null;
            if ($riwayatKelasId) {
                $kelas = Kelas::find($riwayatKelasId);
            }
        }

        if (! $kelas) {
            $konkeName = preg_replace(
                '/\s+/',
                ' ',
                trim((string) ($student->konke?->name_konke ?? $student->dataPribadi?->konkes?->name_konke ?? ''))
            ) ?? '';

            return $konkeName !== '' ? mb_substr($konkeName, 0, 60) : null;
        }

        $tingkat = preg_replace('/\s+/', ' ', trim((string) ($kelas->kelas ?? ''))) ?? '';
        $namaKelas = preg_replace('/\s+/', ' ', trim((string) ($kelas->name_kelas ?? ''))) ?? '';

        if ($tingkat !== '' && $namaKelas !== '') {
            $combined = str_starts_with(strtoupper($namaKelas), strtoupper($tingkat . ' '))
                ? $namaKelas
                : "{$tingkat} {$namaKelas}";
        } else {
            $combined = $namaKelas !== '' ? $namaKelas : $tingkat;
        }

        $combined = trim($combined);

        return $combined !== '' ? mb_substr($combined, 0, 60) : null;
    }
}
