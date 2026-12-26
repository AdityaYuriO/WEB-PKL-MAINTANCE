<?php

namespace App\Services;

use App\Jobs\GenerateRecap2026AiJob;
use App\Models\StudentRecapAiResult;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Database\QueryException;
use Illuminate\Bus\UniqueLock;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class Recap2026AiService
{
    /**
     * Mengambil hasil AI tersimpan secara persisten.
     * Hanya menjadwalkan 1 kali Job AI ketika siswa pertama kali membuka Recap dan provider aktif.
     * Refresh / buka ulang tidak pernah memicu pemanggilan AI baru maupun regenerasi otomatis.
     *
     * @param  array<string, mixed>  $recap
     * @return array{predikat: string, alasan: string, apresiasi: string, source: string, has_specific_predicate: bool, status: string}
     */
    public function resolveForStudent(int $studentId, array $recap): array
    {
        $year = (int) ($recap['year'] ?? config('recap.year', 2026));

        if (empty($recap['has_any_data'])) {
            return [
                'predikat' => 'Langkah Baru Menanti',
                'alasan' => 'Belum ada catatan absensi atau jurnal PKL yang tercatat sepanjang 2026.',
                'apresiasi' => 'Setiap perjalanan besar selalu dimulai dari satu langkah pertama. Semoga tahun berikutnya penuh pengalaman dan cerita berharga.',
                'source' => StudentRecapAiResult::SOURCE_SYSTEM,
                'has_specific_predicate' => false,
                'status' => StudentRecapAiResult::STATUS_COMPLETED,
            ];
        }

        $fallback = $this->buildDeterministicFallback($recap);

        // Jika tabel migrasi belum dijalankan, tetap bisa dibuka dengan fallback tanpa error
        if (! Schema::hasTable('student_recap_ai_results')) {
            return array_merge($fallback, ['status' => StudentRecapAiResult::STATUS_COMPLETED]);
        }

        // 1) Cek apakah hasil sudah tersimpan untuk siswa + periode 2026
        $existing = StudentRecapAiResult::query()
            ->where('user_id', $studentId)
            ->where('period_year', $year)
            ->first();

        if ($existing instanceof StudentRecapAiResult) {
            return $this->formatStoredOrFallback($existing, $fallback);
        }

        // 2) Belum ada -> buat record dengan lock idempoten agar buka dari beberapa perangkat tidak dobel
        $lock = Cache::lock('recap_2026_init_'.$studentId.'_'.$year, 15);
        $acquired = false;

        try {
            $acquired = $lock->get();

            $existingAfterLock = StudentRecapAiResult::query()
                ->where('user_id', $studentId)
                ->where('period_year', $year)
                ->first();

            if ($existingAfterLock instanceof StudentRecapAiResult) {
                return $this->formatStoredOrFallback($existingAfterLock, $fallback);
            }

            if (! $acquired) {
                // Request paralel lain sedang membuat record pertama kali; tampilkan fallback sementara tanpa double-dispatch
                return array_merge($fallback, ['status' => StudentRecapAiResult::STATUS_PROCESSING]);
            }

            $provider = $this->resolveProviderName();
            $fingerprint = (string) ($recap['fingerprint'] ?? '');
            $now = now();

            try {
                if ($provider === 'none') {
                    // Provider tidak dikonfigurasi -> simpan fallback permanen sekali (nol job, nol token)
                    $record = StudentRecapAiResult::query()->create([
                        'user_id' => $studentId,
                        'period_year' => $year,
                        'status' => StudentRecapAiResult::STATUS_COMPLETED,
                        'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                        'provider' => 'none',
                        'model' => null,
                        'stats_fingerprint' => $fingerprint,
                        'predicate' => $fallback['predikat'],
                        'reason' => $fallback['alasan'],
                        'appreciation' => $fallback['apresiasi'],
                        'has_specific_predicate' => $fallback['has_specific_predicate'],
                        'prompt_tokens' => 0,
                        'completion_tokens' => 0,
                        'total_tokens' => 0,
                        'attempts' => 0,
                        'error_code' => 'provider_not_configured',
                        'processed_at' => $now,
                    ]);

                    return $record->toPredicatePayload();
                }

                // Cek cooldown provider (mis. kuota harian habis / rate limit / API key invalid).
                // Jangan dispatch job atau memanggil AI berulang kali; langsung simpan fallback COMPLETED.
                $cooldown = $this->getActiveCooldown($provider, $year);
                if ($cooldown !== null) {
                    $record = StudentRecapAiResult::query()->create([
                        'user_id' => $studentId,
                        'period_year' => $year,
                        'status' => StudentRecapAiResult::STATUS_COMPLETED,
                        'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                        'provider' => $provider,
                        'model' => $this->resolveConfiguredModel($provider),
                        'stats_fingerprint' => $fingerprint,
                        'predicate' => $fallback['predikat'],
                        'reason' => $fallback['alasan'],
                        'appreciation' => $fallback['apresiasi'],
                        'has_specific_predicate' => $fallback['has_specific_predicate'],
                        'prompt_tokens' => 0,
                        'completion_tokens' => 0,
                        'total_tokens' => 0,
                        'attempts' => 0,
                        'error_code' => substr((string) $cooldown['reason'], 0, 64),
                        'processed_at' => $now,
                    ]);

                    return $record->toPredicatePayload();
                }

                // Provider aktif -> simpan fallback awal + status pending, lalu dispatch Job (tidak blokir UI)
                $record = StudentRecapAiResult::query()->create([
                    'user_id' => $studentId,
                    'period_year' => $year,
                    'status' => StudentRecapAiResult::STATUS_PENDING,
                    'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                    'provider' => $provider,
                    'model' => $this->resolveConfiguredModel($provider),
                    'stats_fingerprint' => $fingerprint,
                    'predicate' => $fallback['predikat'],
                    'reason' => $fallback['alasan'],
                    'appreciation' => $fallback['apresiasi'],
                    'has_specific_predicate' => $fallback['has_specific_predicate'],
                    'prompt_tokens' => 0,
                    'completion_tokens' => 0,
                    'total_tokens' => 0,
                    'attempts' => 0,
                ]);
            } catch (QueryException $e) {
                // Race condition tertahan unique index (user_id, period_year)
                $winner = StudentRecapAiResult::query()
                    ->where('user_id', $studentId)
                    ->where('period_year', $year)
                    ->first();

                if ($winner instanceof StudentRecapAiResult) {
                    return $this->formatStoredOrFallback($winner, $fallback);
                }

                return array_merge($fallback, ['status' => StudentRecapAiResult::STATUS_COMPLETED]);
            }

            $this->dispatchAiJob($record, $recap, $fallback);

            return $record->toPredicatePayload();
        } finally {
            if ($acquired) {
                $lock->release();
            }
        }
    }

    /**
     * Regenerasi khusus Administrator (eksplisit, tidak pernah dipanggil siswa maupun otomatis).
     *
     * @param  array<string, mixed>  $recap
     */
    public function triggerAdminRegeneration(int $studentId, int $adminUserId, array $recap): StudentRecapAiResult
    {
        $year = (int) ($recap['year'] ?? config('recap.year', 2026));
        $fallback = $this->buildDeterministicFallback($recap);
        $provider = $this->resolveProviderName();
        $now = now();

        $record = StudentRecapAiResult::query()->firstOrNew([
            'user_id' => $studentId,
            'period_year' => $year,
        ]);

        $record->provider = $provider;
        $record->model = $provider === 'none' ? null : $this->resolveConfiguredModel($provider);
        $record->stats_fingerprint = (string) ($recap['fingerprint'] ?? '');
        $record->predicate = $fallback['predikat'];
        $record->reason = $fallback['alasan'];
        $record->appreciation = $fallback['apresiasi'];
        $record->has_specific_predicate = $fallback['has_specific_predicate'];
        $record->source = StudentRecapAiResult::SOURCE_FALLBACK;
        $record->regenerated_by = $adminUserId;
        $record->regenerated_at = $now;
        $record->error_code = $provider === 'none' ? 'provider_not_configured' : null;
        $record->status = $provider === 'none'
            ? StudentRecapAiResult::STATUS_COMPLETED
            : StudentRecapAiResult::STATUS_PENDING;
        $record->processed_at = $provider === 'none' ? $now : null;
        $record->locked_at = null;
        $record->save();

        if ($provider !== 'none') {
            // Hanya aksi manual Administrator yang membuka cooldown agar pengujian ulang langsung berjalan
            $this->clearCooldown($provider, $year);
            $this->dispatchAiJob($record, $recap, $fallback, true);
        }

        return $record->fresh() ?? $record;
    }

    /**
     * Dipanggil dari GenerateRecap2026AiJob dengan locking atomik & pencatatan token.
     *
     * @param  array<string, mixed>  $promptSummary
     * @param  array<string, mixed>  $fallbackPayload
     * @param  array<string, int>  $statsForGuard
     */
    public function processQueuedRecord(
        int $recordId,
        array $promptSummary,
        array $fallbackPayload,
        array $statsForGuard
    ): void {
        $lock = Cache::lock('recap_2026_job_'.$recordId, 45);
        if (! $lock->get()) {
            return;
        }

        try {
            $record = StudentRecapAiResult::query()->find($recordId);
            if (! $record instanceof StudentRecapAiResult) {
                return;
            }

            // Hanya transisi dari pending -> processing (cegah eksekusi ganda / regenerasi liar)
            $claimed = StudentRecapAiResult::query()
                ->whereKey($recordId)
                ->where('status', StudentRecapAiResult::STATUS_PENDING)
                ->update([
                    'status' => StudentRecapAiResult::STATUS_PROCESSING,
                    'locked_at' => now(),
                    'attempts' => (int) $record->attempts + 1,
                    'updated_at' => now(),
                ]);

            if ($claimed !== 1) {
                return;
            }

            $provider = $this->resolveProviderName();
            $apiKey = trim((string) config('recap.ai.api_key', ''));
            $model = $provider === 'none' ? null : $this->resolveConfiguredModel($provider);

            if ($provider === 'none' || $apiKey === '') {
                StudentRecapAiResult::query()->whereKey($recordId)->update([
                    'status' => StudentRecapAiResult::STATUS_COMPLETED,
                    'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                    'provider' => 'none',
                    'model' => null,
                    'predicate' => $fallbackPayload['predikat'],
                    'reason' => $fallbackPayload['alasan'],
                    'appreciation' => $fallbackPayload['apresiasi'],
                    'has_specific_predicate' => (bool) ($fallbackPayload['has_specific_predicate'] ?? false),
                    'error_code' => 'provider_not_configured',
                    'locked_at' => null,
                    'processed_at' => now(),
                    'updated_at' => now(),
                ]);

                return;
            }

            // Jika cooldown baru saja aktif akibat job lain menabrak kuota/rate limit,
            // langsung simpan fallback COMPLETED tanpa melakukan panggilan HTTP tambahan.
            $cooldown = $this->getActiveCooldown($provider, (int) $record->period_year);
            if ($cooldown !== null) {
                $this->persistFailureWithFallback(
                    $recordId,
                    $provider,
                    $model,
                    $fallbackPayload,
                    ['prompt_tokens' => 0, 'completion_tokens' => 0, 'total_tokens' => 0],
                    (string) $cooldown['reason']
                );

                return;
            }

            $response = $this->callProvider($provider, $apiKey, $model, $promptSummary, (int) $record->period_year);
            $usage = $response['usage'];

            if ($response['error_code'] !== null || ! is_string($response['text']) || trim($response['text']) === '') {
                $this->persistFailureWithFallback(
                    $recordId,
                    $provider,
                    $model,
                    $fallbackPayload,
                    $usage,
                    $response['error_code'] ?? 'empty_response'
                );

                return;
            }

            $parsed = $this->decodeJsonObject($response['text']);
            if ($parsed === null) {
                $this->persistFailureWithFallback($recordId, $provider, $model, $fallbackPayload, $usage, 'invalid_json');

                return;
            }

            $predikat = $this->cleanText($parsed['predikat'] ?? '', 60);
            $alasan = $this->cleanText($parsed['alasan'] ?? '', 220);
            $apresiasi = $this->cleanText($parsed['apresiasi'] ?? '', 320);

            if ($predikat === '' || $alasan === '' || $apresiasi === '') {
                $this->persistFailureWithFallback($recordId, $provider, $model, $fallbackPayload, $usage, 'incomplete_json');

                return;
            }

            $candidate = [
                'predikat' => $predikat,
                'alasan' => $alasan,
                'apresiasi' => $apresiasi,
            ];

            if (! $this->isConsistentWithStats($candidate, $statsForGuard)) {
                $this->persistFailureWithFallback($recordId, $provider, $model, $fallbackPayload, $usage, 'consistency_rejected');

                return;
            }

            $volume = (int) ($statsForGuard['total_hari_kehadiran'] ?? 0) + (int) ($statsForGuard['total_jurnal'] ?? 0);

            StudentRecapAiResult::query()->whereKey($recordId)->update([
                'status' => StudentRecapAiResult::STATUS_COMPLETED,
                'source' => StudentRecapAiResult::SOURCE_AI,
                'provider' => $provider,
                'model' => $model,
                'predicate' => $predikat,
                'reason' => $alasan,
                'appreciation' => $apresiasi,
                'has_specific_predicate' => $volume >= 3,
                'prompt_tokens' => $usage['prompt_tokens'],
                'completion_tokens' => $usage['completion_tokens'],
                'total_tokens' => $usage['total_tokens'],
                'error_code' => null,
                'locked_at' => null,
                'processed_at' => now(),
                'updated_at' => now(),
            ]);

            $this->clearCooldown($provider, (int) $record->period_year);

            Log::info('Recap 2026 AI selesai.', [
                'record_id' => $recordId,
                'provider' => $provider,
                'model' => $model,
                'total_tokens' => $usage['total_tokens'],
            ]);
        } catch (\Throwable $e) {
            Log::warning('Recap 2026 AI job gagal.', [
                'record_id' => $recordId,
                'exception' => class_basename($e),
            ]);

            $this->persistFailureWithFallback(
                $recordId,
                $this->resolveProviderName(),
                null,
                $fallbackPayload,
                ['prompt_tokens' => 0, 'completion_tokens' => 0, 'total_tokens' => 0],
                'exception_'.strtolower(class_basename($e))
            );
        } finally {
            $lock->release();
        }
    }

    /**
     * Kompatibilitas dengan pemanggil lama bila ada.
     *
     * @param  array<string, mixed>  $recap
     * @return array{predikat: string, alasan: string, apresiasi: string, source: string, has_specific_predicate: bool, status: string}
     */
    public function generatePredicate(int $studentId, array $recap): array
    {
        return $this->resolveForStudent($studentId, $recap);
    }

    /**
     * @param  array<string, mixed>  $fallback
     * @return array{predikat: string, alasan: string, apresiasi: string, source: string, has_specific_predicate: bool, status: string}
     */
    private function formatStoredOrFallback(StudentRecapAiResult $record, array $fallback): array
    {
        if (empty($record->predicate) || empty($record->reason) || empty($record->appreciation)) {
            return array_merge($fallback, ['status' => (string) $record->status]);
        }

        return $record->toPredicatePayload();
    }

    /**
     * @param  array<string, mixed>  $recap
     * @param  array<string, mixed>  $fallback
     */
    private function dispatchAiJob(
        StudentRecapAiResult $record,
        array $recap,
        array $fallback,
        bool $releaseUniqueLock = false
    ): void {
        $promptSummary = $this->buildPrivacySafePromptData($recap);
        $statsForGuard = [
            'tepat_waktu' => (int) ($recap['attendance']['tepat_waktu'] ?? 0),
            'terlambat' => (int) ($recap['attendance']['terlambat'] ?? 0),
            'total_hari_kehadiran' => (int) ($recap['attendance']['total_hari_kehadiran'] ?? 0),
            'total_jurnal' => (int) ($recap['journals']['total_jurnal'] ?? 0),
        ];

        $job = new GenerateRecap2026AiJob(
            (int) $record->id,
            (int) $record->user_id,
            (int) $record->period_year,
            $promptSummary,
            $fallback,
            $statsForGuard
        );

        // Saat Administrator memicu regenerasi manual, lepas lock ShouldBeUnique sebelumnya agar job baru langsung terjadwal
        if ($releaseUniqueLock && $job instanceof ShouldBeUnique) {
            (new UniqueLock(Cache::store()))->release($job);
        }

        // Pada queue sync, jalankan setelah response HTTP dikirim agar halaman Recap tidak tertahan
        if ((string) config('queue.default', 'sync') === 'sync') {
            dispatch($job)->afterResponse();
        } else {
            dispatch($job);
        }
    }

    /**
     * @param  array<string, mixed>  $fallbackPayload
     * @param  array{prompt_tokens: int, completion_tokens: int, total_tokens: int}  $usage
     */
    private function persistFailureWithFallback(
        int $recordId,
        string $provider,
        ?string $model,
        array $fallbackPayload,
        array $usage,
        string $errorCode
    ): void {
        // Jika fallback lokal berhasil disimpan, status tetap COMPLETED dengan source = FALLBACK
        // agar Recap siswa langsung tuntas dan tidak memicu pemanggilan ulang otomatis.
        StudentRecapAiResult::query()->whereKey($recordId)->update([
            'status' => StudentRecapAiResult::STATUS_COMPLETED,
            'source' => StudentRecapAiResult::SOURCE_FALLBACK,
            'provider' => $provider,
            'model' => $model,
            'predicate' => $fallbackPayload['predikat'],
            'reason' => $fallbackPayload['alasan'],
            'appreciation' => $fallbackPayload['apresiasi'],
            'has_specific_predicate' => (bool) ($fallbackPayload['has_specific_predicate'] ?? false),
            'prompt_tokens' => max(0, (int) ($usage['prompt_tokens'] ?? 0)),
            'completion_tokens' => max(0, (int) ($usage['completion_tokens'] ?? 0)),
            'total_tokens' => max(0, (int) ($usage['total_tokens'] ?? 0)),
            'error_code' => substr($errorCode, 0, 64),
            'locked_at' => null,
            'processed_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * @return array{reason: string, until: int}|null
     */
    public function getActiveCooldown(string $provider, int $year): ?array
    {
        $state = Cache::get($this->cooldownCacheKey($provider, $year));
        if (! is_array($state)) {
            return null;
        }

        $until = (int) ($state['until'] ?? 0);
        $reason = (string) ($state['reason'] ?? '');
        if ($reason === '' || $until <= time()) {
            Cache::forget($this->cooldownCacheKey($provider, $year));

            return null;
        }

        return ['reason' => $reason, 'until' => $until];
    }

    private function setCooldown(string $provider, int $year, string $reason, ?string $retryAfterHeader = null): void
    {
        $ttl = $this->resolveCooldownSeconds($reason, $retryAfterHeader);
        if ($ttl <= 0) {
            return;
        }

        Cache::put(
            $this->cooldownCacheKey($provider, $year),
            ['reason' => $reason, 'until' => time() + $ttl],
            $ttl
        );
    }

    public function clearCooldown(string $provider, int $year): void
    {
        Cache::forget($this->cooldownCacheKey($provider, $year));
    }

    private function cooldownCacheKey(string $provider, int $year): string
    {
        return 'recap_2026_ai_cooldown:'.$year.':'.strtolower(trim($provider));
    }

    private function resolveCooldownSeconds(string $reason, ?string $retryAfterHeader): int
    {
        $retrySeconds = null;
        if (is_string($retryAfterHeader) && trim($retryAfterHeader) !== '') {
            $raw = trim($retryAfterHeader);
            if (ctype_digit($raw)) {
                $retrySeconds = (int) $raw;
            } else {
                $ts = strtotime($raw);
                if ($ts !== false && $ts > time()) {
                    $retrySeconds = $ts - time();
                }
            }
        }

        return match ($reason) {
            'quota_exceeded' => min(max($retrySeconds ?? 21600, 3600), 86400),
            'invalid_api_key' => 1800,
            'rate_limit' => min(max($retrySeconds ?? 60, 15), 600),
            'server_error' => min(max($retrySeconds ?? 120, 30), 600),
            default => 0,
        };
    }

    /**
     * @param  array<string, mixed>|null  $errJson
     */
    private function classifyHttpError(int $status, ?array $errJson): string
    {
        if (in_array($status, [401, 403], true)) {
            return 'invalid_api_key';
        }

        $apiErrCodeRaw = is_string(data_get($errJson, 'error.code')) ? data_get($errJson, 'error.code') : '';
        $apiErrCode = strtolower((string) preg_replace('/[^a-zA-Z0-9_\-]/', '', $apiErrCodeRaw));
        $apiErrType = strtolower((string) data_get($errJson, 'error.type', ''));
        $apiErrStatus = strtolower((string) data_get($errJson, 'error.status', ''));
        $apiErrMsg = strtolower((string) data_get($errJson, 'error.message', ''));
        $haystack = trim($apiErrCode.' '.$apiErrType.' '.$apiErrStatus.' '.$apiErrMsg);

        if ($status === 429) {
            $quotaKeywords = [
                'quota',
                'insufficient_quota',
                'tokens per day',
                'requests per day',
                'tpd',
                'rpd',
                'daily',
                'billing',
                'credit',
                'resource_exhausted',
            ];
            foreach ($quotaKeywords as $kw) {
                if (str_contains($haystack, $kw)) {
                    return 'quota_exceeded';
                }
            }

            return 'rate_limit';
        }

        if ($status >= 500 && $status <= 599) {
            return 'server_error';
        }

        return substr('http_'.$status.($apiErrCode !== '' ? ':'.$apiErrCode : ''), 0, 64);
    }

    public function resolveProviderName(): string
    {
        $configured = strtolower(trim((string) config('recap.ai.provider', 'auto')));
        $apiKey = trim((string) config('recap.ai.api_key', ''));
        $endpoint = strtolower(trim((string) config('recap.ai.endpoint', '')));
        $model = strtolower(trim((string) config('recap.ai.model', '')));

        if ($configured === 'none' || $apiKey === '') {
            return 'none';
        }

        if (in_array($configured, ['gemini', 'openai', 'groq'], true)) {
            return $configured;
        }

        if (str_contains($endpoint, 'generativelanguage.googleapis.com') || str_starts_with($model, 'gemini')) {
            return 'gemini';
        }

        if (str_contains($endpoint, 'groq.com') || str_starts_with($apiKey, 'gsk_')) {
            return 'groq';
        }

        if (str_starts_with($apiKey, 'AIza')) {
            return 'gemini';
        }

        return 'openai';
    }

    private function resolveConfiguredModel(string $provider): string
    {
        $configured = trim((string) config('recap.ai.model', ''));
        if ($configured !== '') {
            return $configured;
        }

        if ($provider === 'gemini') {
            return 'gemini-2.0-flash';
        }

        if ($provider === 'groq') {
            return 'openai/gpt-oss-20b';
        }

        return 'gpt-4o-mini';
    }

    /**
     * @param  array<string, mixed>  $promptSummary
     * @return array{text: string|null, usage: array{prompt_tokens: int, completion_tokens: int, total_tokens: int}, error_code: string|null}
     */
    private function callProvider(string $provider, string $apiKey, ?string $model, array $promptSummary, int $year = 2026): array
    {
        $emptyUsage = ['prompt_tokens' => 0, 'completion_tokens' => 0, 'total_tokens' => 0];

        $systemInstruction = 'Penulis editorial yearly recap PKL sekolah (bahasa Indonesia, hangat, positif, faktual). '
            .'Jangan mengarang angka, jangan sebut identitas pribadi, jangan menghakimi, tanpa emoji. '
            .'Jika total_hari_kehadiran+total_jurnal<3, hindari julukan "Si Paling". '
            .'Balas JSON valid saja: {"predikat":"maks 4 kata","alasan":"1 kalimat faktual","apresiasi":"1-2 kalimat positif"}.';

        $userPrompt = 'Data: '.json_encode($promptSummary, JSON_UNESCAPED_UNICODE);

        $timeout = max(3, (int) config('recap.ai.timeout', 12));
        $connectTimeout = max(2, (int) config('recap.ai.connect_timeout', 5));

        try {
            if ($provider === 'gemini') {
                $resolvedModel = $model ?: 'gemini-2.0-flash';
                $endpoint = trim((string) config('recap.ai.endpoint', ''));
                if ($endpoint === '') {
                    $endpoint = 'https://generativelanguage.googleapis.com/v1beta/models/'.urlencode($resolvedModel).':generateContent';
                }

                $response = Http::timeout($timeout)
                    ->connectTimeout($connectTimeout)
                    ->withHeaders(['x-goog-api-key' => $apiKey])
                    ->post($endpoint, [
                        'systemInstruction' => ['parts' => [['text' => $systemInstruction]]],
                        'contents' => [['parts' => [['text' => $userPrompt]]]],
                        'generationConfig' => [
                            'temperature' => 0.35,
                            'maxOutputTokens' => 200,
                            'responseMimeType' => 'application/json',
                        ],
                    ]);

                if (! $response->successful()) {
                    $errJson = is_array($response->json()) ? $response->json() : null;
                    $classified = $this->classifyHttpError($response->status(), $errJson);
                    $this->setCooldown($provider, $year, $classified, $response->header('Retry-After'));

                    Log::warning('Recap 2026 AI HTTP error.', [
                        'provider' => $provider,
                        'model' => $resolvedModel,
                        'status' => $response->status(),
                        'classified' => $classified,
                    ]);

                    return ['text' => null, 'usage' => $emptyUsage, 'error_code' => $classified];
                }

                $json = $response->json();
                $pTokens = (int) data_get($json, 'usageMetadata.promptTokenCount', 0);
                $cTokens = (int) data_get($json, 'usageMetadata.candidatesTokenCount', 0);
                $tTokens = (int) data_get($json, 'usageMetadata.totalTokenCount', $pTokens + $cTokens);

                return [
                    'text' => is_string(data_get($json, 'candidates.0.content.parts.0.text'))
                        ? data_get($json, 'candidates.0.content.parts.0.text')
                        : null,
                    'usage' => [
                        'prompt_tokens' => max(0, $pTokens),
                        'completion_tokens' => max(0, $cTokens),
                        'total_tokens' => max(0, $tTokens),
                    ],
                    'error_code' => null,
                ];
            }

            $resolvedModel = $model ?: $this->resolveConfiguredModel($provider);
            $endpoint = trim((string) config('recap.ai.endpoint', ''));
            if ($endpoint === '') {
                $endpoint = $provider === 'groq'
                    ? 'https://api.groq.com/openai/v1/chat/completions'
                    : 'https://api.openai.com/v1/chat/completions';
            }

            $isGroq = $provider === 'groq' || str_contains(strtolower($endpoint), 'groq.com');
            $isReasoningModel = (bool) preg_match('/(?:gpt-oss|deepseek-r1|qwen3|\bo[134](?:-|$))/i', $resolvedModel);

            $payload = [
                'model' => $resolvedModel,
                'temperature' => 0.35,
                'response_format' => ['type' => 'json_object'],
                'messages' => [
                    ['role' => 'system', 'content' => $systemInstruction],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ];

            if ($isGroq) {
                // Groq mewajibkan max_completion_tokens; model reasoning (mis. openai/gpt-oss-20b)
                // memakai token reasoning sebelum mengisi content JSON sehingga butuh ruang cukup
                // agar tidak terpotong / memicu json_validate_failed (HTTP 400).
                if ($isReasoningModel) {
                    $payload['max_completion_tokens'] = 700;
                    $payload['reasoning_effort'] = 'low';
                    $payload['include_reasoning'] = false;
                } else {
                    $payload['max_completion_tokens'] = 250;
                }
            } else {
                $payload['max_tokens'] = 200;
            }

            $response = Http::timeout($timeout)
                ->connectTimeout($connectTimeout)
                ->withToken($apiKey)
                ->post($endpoint, $payload);

            if (! $response->successful()) {
                $errJson = is_array($response->json()) ? $response->json() : null;
                $apiErrCodeRaw = is_string(data_get($errJson, 'error.code')) ? data_get($errJson, 'error.code') : '';
                $apiErrCode = strtolower((string) preg_replace('/[^a-zA-Z0-9_\-]/', '', $apiErrCodeRaw));
                $apiErrType = $this->cleanText(data_get($errJson, 'error.type'), 60);
                $apiErrMsg = $this->cleanText(data_get($errJson, 'error.message'), 220);
                if ($apiErrMsg !== '') {
                    $apiErrMsg = (string) preg_replace('/\b(?:gsk_|sk-|AIza)[A-Za-z0-9_\-]{8,}\b/', '[REDACTED]', $apiErrMsg);
                }

                $classified = $this->classifyHttpError($response->status(), $errJson);
                $this->setCooldown($provider, $year, $classified, $response->header('Retry-After'));

                Log::warning('Recap 2026 AI HTTP error.', [
                    'provider' => $provider,
                    'model' => $resolvedModel,
                    'status' => $response->status(),
                    'classified' => $classified,
                    'error_code' => $apiErrCode !== '' ? $apiErrCode : null,
                    'error_type' => $apiErrType !== '' ? $apiErrType : null,
                    'message' => $apiErrMsg !== '' ? $apiErrMsg : null,
                ]);

                return [
                    'text' => null,
                    'usage' => $emptyUsage,
                    'error_code' => $classified,
                ];
            }

            $json = $response->json();
            if (! is_array($json)) {
                return ['text' => null, 'usage' => $emptyUsage, 'error_code' => 'invalid_json'];
            }

            $pTokens = max(0, (int) data_get($json, 'usage.prompt_tokens', 0));
            $cTokens = max(0, (int) data_get($json, 'usage.completion_tokens', 0));
            $tTokens = max(0, (int) data_get($json, 'usage.total_tokens', 0));
            if ($tTokens === 0 && ($pTokens + $cTokens) > 0) {
                $tTokens = $pTokens + $cTokens;
            }
            $usage = [
                'prompt_tokens' => $pTokens,
                'completion_tokens' => $cTokens,
                'total_tokens' => $tTokens,
            ];

            $finishReason = strtolower(trim((string) data_get($json, 'choices.0.finish_reason', '')));
            if ($finishReason === 'length') {
                return ['text' => null, 'usage' => $usage, 'error_code' => 'truncated_response'];
            }

            $content = data_get($json, 'choices.0.message.content');

            return [
                'text' => (is_string($content) && trim($content) !== '') ? $content : null,
                'usage' => $usage,
                'error_code' => (is_string($content) && trim($content) !== '') ? null : 'empty_response',
            ];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            $msg = strtolower($e->getMessage());
            $errCode = (str_contains($msg, 'timed out') || str_contains($msg, 'timeout'))
                ? 'timeout'
                : 'connection_failed';

            return ['text' => null, 'usage' => $emptyUsage, 'error_code' => $errCode];
        } catch (\Throwable $e) {
            return ['text' => null, 'usage' => $emptyUsage, 'error_code' => 'request_error'];
        }
    }

    /**
     * Hanya kirim ringkasan agregat dan cuplikan singkat tersanitasi (nol PII, hemat token).
     *
     * @param  array<string, mixed>  $recap
     * @return array<string, mixed>
     */
    private function buildPrivacySafePromptData(array $recap): array
    {
        $att = $recap['attendance'] ?? [];
        $jur = $recap['journals'] ?? [];

        return [
            'tepat_waktu' => (int) ($att['tepat_waktu'] ?? 0),
            'terlambat' => (int) ($att['terlambat'] ?? 0),
            'hadir_umum' => (int) ($att['hadir_tanpa_label_waktu'] ?? 0),
            'total_hari_kehadiran' => (int) ($att['total_hari_kehadiran'] ?? 0),
            'persen_tepat_waktu' => $att['ketepatan_waktu_persen'] ?? null,
            'total_jurnal' => (int) ($jur['total_jurnal'] ?? 0),
            'hari_jurnal' => (int) ($jur['active_jurnal_days'] ?? 0),
            'tema' => array_slice(array_values((array) ($jur['top_activities'] ?? [])), 0, 4),
            'cuplikan' => array_slice(array_values((array) ($jur['sanitized_excerpts'] ?? [])), 0, 2),
        ];
    }

    /**
     * @param  array{predikat: string, alasan: string, apresiasi: string}  $result
     * @param  array<string, int>  $stats
     */
    private function isConsistentWithStats(array $result, array $stats): bool
    {
        $tw = (int) ($stats['tepat_waktu'] ?? 0);
        $tl = (int) ($stats['terlambat'] ?? 0);
        $tj = (int) ($stats['total_jurnal'] ?? 0);
        $totalHari = (int) ($stats['total_hari_kehadiran'] ?? 0);

        $predikatLower = mb_strtolower($result['predikat'], 'UTF-8');
        $combined = mb_strtolower($result['predikat'].' '.$result['alasan'].' '.$result['apresiasi'], 'UTF-8');

        $blockedWords = ['malas', 'buruk', 'payah', 'gagal', 'bodoh', 'parah', 'ceroboh', 'tidak disiplin', 'mengecewakan'];
        foreach ($blockedWords as $bad) {
            if (str_contains($combined, $bad)) {
                return false;
            }
        }

        if ($tw === 0 && (str_contains($predikatLower, 'gercep') || str_contains($predikatLower, 'on time') || str_contains($predikatLower, 'tepat waktu'))) {
            return false;
        }

        if ($tj === 0 && (str_contains($predikatLower, 'jurnal') || str_contains($predikatLower, 'penulis') || str_contains($predikatLower, 'produktif'))) {
            return false;
        }

        if ($tl === 0 && str_contains($combined, 'terlambat') && ! str_contains($combined, 'tanpa terlambat') && ! str_contains($combined, 'tidak pernah terlambat') && ! str_contains($combined, '0 terlambat')) {
            return false;
        }

        if (($totalHari + $tj) < 3 && str_contains($predikatLower, 'si paling')) {
            return false;
        }

        return true;
    }

    /**
     * @param  array<string, mixed>  $recap
     * @return array{predikat: string, alasan: string, apresiasi: string, source: string, has_specific_predicate: bool}
     */
    public function buildDeterministicFallback(array $recap): array
    {
        $att = $recap['attendance'] ?? [];
        $jur = $recap['journals'] ?? [];

        $tw = (int) ($att['tepat_waktu'] ?? 0);
        $tl = (int) ($att['terlambat'] ?? 0);
        $totalHari = (int) ($att['total_hari_kehadiran'] ?? 0);
        $pct = $att['ketepatan_waktu_persen'] ?? null;
        $tj = (int) ($jur['total_jurnal'] ?? 0);

        if (($totalHari + $tj) < 3) {
            return [
                'predikat' => 'Langkah Awal yang Berarti',
                'alasan' => $totalHari > 0 && $tj > 0
                    ? "Tercatat {$totalHari} hari kehadiran dan {$tj} jurnal PKL sepanjang 2026."
                    : ($totalHari > 0
                        ? "Tercatat {$totalHari} hari kehadiran PKL sepanjang 2026."
                        : "Tercatat {$tj} entri jurnal PKL sepanjang 2026."),
                'apresiasi' => 'Setiap langkah kecil yang kamu jalani selama PKL tetap menjadi bagian penting dari proses belajar. Terus lanjutkan dan catat pengalaman berikutnya.',
                'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                'has_specific_predicate' => false,
            ];
        }

        if ($tw >= 5 && $tl === 0 && $tj >= 5) {
            return [
                'predikat' => 'Si Paling Konsisten',
                'alasan' => "Kamu hadir tepat waktu {$tw} kali tanpa catatan keterlambatan sekaligus menuliskan {$tj} jurnal PKL sepanjang 2026.",
                'apresiasi' => 'Ritme disiplin dan ketekunanmu mencatat aktivitas adalah bekal luar biasa untuk dunia kerja. Pertahankan kebiasaan baik ini.',
                'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                'has_specific_predicate' => true,
            ];
        }

        if ($tw >= 3 && $tl === 0) {
            return [
                'predikat' => 'Si Paling Gercep',
                'alasan' => "Seluruh {$tw} catatan kehadiran berlabel waktu milikmu tercatat tepat waktu selama tahun 2026.",
                'apresiasi' => 'Ketepatan waktumu mencerminkan rasa tanggung jawab yang kuat. Terima kasih sudah memulai hari PKL dengan semangat.',
                'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                'has_specific_predicate' => true,
            ];
        }

        if ($tw >= 3 && $pct !== null && $pct >= 80) {
            return [
                'predikat' => 'Si Paling On Time',
                'alasan' => "{$tw} dari ".($tw + $tl)." catatan kehadiran berlabel waktu ({$pct}%) tercapai tepat waktu selama 2026.",
                'apresiasi' => 'Konsistensi datang tepat waktu di tengah padatnya aktivitas PKL layak diapresiasi. Terus jaga ritme positif ini.',
                'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                'has_specific_predicate' => true,
            ];
        }

        if ($tj >= 10 && ($totalHari === 0 || $tj >= $totalHari)) {
            return [
                'predikat' => 'Si Paling Produktif',
                'alasan' => "Sebanyak {$tj} jurnal kegiatan PKL telah berhasil kamu dokumentasikan selama tahun 2026.",
                'apresiasi' => 'Kerajinanmu merekam setiap pengalaman membuat perjalanan PKL 2026 penuh cerita yang bisa dikenang dan dibanggakan.',
                'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                'has_specific_predicate' => true,
            ];
        }

        if ($tj >= 3 && $tw === 0 && $tl === 0) {
            return [
                'predikat' => 'Si Paling Rajin',
                'alasan' => "Kamu telah menuliskan {$tj} catatan jurnal kegiatan PKL sepanjang tahun 2026.",
                'apresiasi' => 'Ketelatenanmu menulis proses belajar adalah bentuk komitmen nyata. Semoga setiap catatan menjadi pijakan kuat untuk langkah selanjutnya.',
                'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                'has_specific_predicate' => true,
            ];
        }

        if ($tl > 0) {
            return [
                'predikat' => 'Si Paling Pejuang',
                'alasan' => $tj > 0
                    ? "Kamu tetap hadir di {$totalHari} hari yang tercatat dan menulis {$tj} jurnal meski menghadapi {$tl} kali keterlambatan."
                    : "Kamu tetap aktif menjalani {$totalHari} hari kehadiran yang tercatat di tengah {$tl} kali keterlambatan sepanjang 2026.",
                'apresiasi' => 'Tidak ada perjalanan belajar yang selalu mulus, dan kamu membuktikan dirimu tetap melangkah maju. Terus bertumbuh dan perkuat ritme terbaikmu.',
                'source' => StudentRecapAiResult::SOURCE_FALLBACK,
                'has_specific_predicate' => true,
            ];
        }

        return [
            'predikat' => 'Si Paling Tekun',
            'alasan' => $tj > 0
                ? "Tercatat {$totalHari} hari kehadiran dan {$tj} jurnal PKL selama tahun 2026."
                : "Tercatat {$totalHari} hari kehadiran PKL selama tahun 2026.",
            'apresiasi' => 'Terima kasih sudah hadir dan berproses sepanjang tahun ini. Setiap pengalaman PKL adalah langkah nyata menuju kesiapan masa depan.',
            'source' => StudentRecapAiResult::SOURCE_FALLBACK,
            'has_specific_predicate' => true,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    private function decodeJsonObject(string $raw): ?array
    {
        $trimmed = trim($raw);
        if (str_starts_with($trimmed, '```')) {
            $trimmed = (string) preg_replace('/^```(?:json)?\s*|\s*```$/i', '', $trimmed);
        }

        $decoded = json_decode($trimmed, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        $start = strpos($trimmed, '{');
        $end = strrpos($trimmed, '}');
        if ($start === false || $end === false || $end <= $start) {
            return null;
        }

        $decoded = json_decode(substr($trimmed, $start, $end - $start + 1), true);

        return is_array($decoded) ? $decoded : null;
    }

    private function cleanText(mixed $value, int $maxLength): string
    {
        if (! is_string($value)) {
            return '';
        }

        $clean = strip_tags($value);
        $clean = (string) preg_replace('/[\x00-\x1F\x7F]+/u', ' ', $clean);
        $clean = (string) preg_replace('/\s+/u', ' ', trim($clean));

        if ($clean === '') {
            return '';
        }

        if (mb_strlen($clean, 'UTF-8') > $maxLength) {
            $clean = rtrim(mb_substr($clean, 0, $maxLength - 1, 'UTF-8')).'…';
        }

        return $clean;
    }
}
