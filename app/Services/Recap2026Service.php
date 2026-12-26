<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Recap2026Service
{
    /**
     * Stopword bahasa Indonesia umum untuk ekstraksi aktivitas/tema yang paling sering muncul di jurnal.
     *
     * @var array<int, string>
     */
    private const STOPWORDS = [
        'yang', 'dan', 'di', 'ke', 'dari', 'untuk', 'pada', 'dengan', 'ini', 'itu', 'adalah', 'sebagai',
        'dalam', 'atau', 'juga', 'sudah', 'akan', 'bisa', 'dapat', 'karena', 'oleh', 'agar', 'saat',
        'saya', 'kami', 'kita', 'kamu', 'mereka', 'nya', 'tidak', 'belum', 'lebih', 'hari', 'tanggal',
        'jam', 'waktu', 'mulai', 'selesai', 'melakukan', 'membuat', 'kegiatan', 'pkl', 'siswa', 'kerja',
        'tempat', 'iduka', 'kantor', 'bagian', 'seperti', 'telah', 'sedang', 'masih', 'serta', 'antara',
        'tentang', 'secara', 'harus', 'lagi', 'sampai', 'hingga', 'lalu', 'kemudian', 'setelah', 'sebelum',
        'tersebut', 'yaitu', 'yakni', 'misalnya', 'hal', 'cara', 'ada', 'bagi', 'semua', 'setiap', 'lain',
        'lainnya', 'sangat', 'cukup', 'baik', 'baru', 'lama', 'satu', 'dua', 'tiga', 'pertama', 'kedua',
        'membantu', 'mengerjakan', 'proses', 'data', 'hasil', 'diberikan', 'arahan', 'pembimbing', 'bapak',
        'ibu', 'kakak', 'mas', 'pak', 'bu', 'dan', 'dll', 'dsb', 'yg', 'dgn', 'utk', 'pd', 'dr', 'sd',
        'ya', 'tidak', 'tidaklah', 'bukan', 'saja', 'hanya', 'tetap', 'walaupun', 'meskipun', 'supaya',
        'tetapi', 'namun', 'sering', 'selalu', 'pernah', 'sambil', 'tanpa', 'ikut', 'bersama', 'masing',
        'hariini', 'pagi', 'siang', 'sore', 'malam', 'minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat',
        'sabtu', 'januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september',
        'oktober', 'november', 'desember', '2026', '2025',
    ];

    /**
     * Membangun ringkasan statistik aktual Recap 2026 khusus milik siswa yang login.
     *
     * @return array<string, mixed>
     */
    public function buildForStudent(User $student): array
    {
        $timezone = (string) config('recap.timezone', 'Asia/Jakarta');
        $startDate = (string) config('recap.start_date', '2026-01-01');
        $endDate = (string) config('recap.end_date', '2026-12-31');
        $maxPhotos = max(1, (int) config('recap.max_photos', 12));

        $attendance = $this->collectAttendanceStats((int) $student->id, $startDate, $endDate, $timezone);
        $journals = $this->collectJournalStats((int) $student->id, $startDate, $endDate, $timezone, $maxPhotos);

        $hasAnyData = (
            $attendance['total_hari_kehadiran'] > 0
            || $attendance['tepat_waktu'] > 0
            || $attendance['terlambat'] > 0
            || $journals['total_jurnal'] > 0
        );

        $attendanceNarrative = $this->buildAttendanceNarrative($attendance, $journals);
        $journalNarrative = $this->buildJournalNarrative($journals);

        $fingerprintPayload = [
            'v' => 1,
            'tw' => $attendance['tepat_waktu'],
            'tl' => $attendance['terlambat'],
            'hk' => $attendance['total_hari_kehadiran'],
            'tj' => $journals['total_jurnal'],
            'hj' => $journals['active_jurnal_days'],
            'top' => $journals['top_activities'],
        ];

        return [
            'student_name' => $this->resolveDisplayName($student),
            'year' => (int) config('recap.year', 2026),
            'period_label' => '1 Januari – 31 Desember 2026',
            'timezone' => $timezone,
            'has_any_data' => $hasAnyData,
            'attendance' => $attendance,
            'attendance_narrative' => $attendanceNarrative,
            'journals' => $journals,
            'journal_narrative' => $journalNarrative,
            'has_photos' => count($journals['photos']) > 0,
            'photos' => $journals['photos'],
            'fingerprint' => hash('sha256', (string) json_encode($fingerprintPayload)),
        ];
    }

    /**
     * Memvalidasi & mengembalikan path absolut foto jurnal siswa untuk endpoint terotorisasi.
     */
    public function resolveStudentJournalPhotoAbsolutePath(int $studentId, int $journalId): ?array
    {
        if (! Schema::hasTable('jurnals')) {
            return null;
        }

        $startDate = (string) config('recap.start_date', '2026-01-01');
        $endDate = (string) config('recap.end_date', '2026-12-31');

        $row = DB::table('jurnals')
            ->where('id', $journalId)
            ->where('user_id', $studentId)
            ->whereDate('tgl', '>=', $startDate)
            ->whereDate('tgl', '<=', $endDate)
            ->first(['foto']);

        if (! $row || ! is_string($row->foto)) {
            return null;
        }

        return $this->resolveSafePhotoPath($row->foto);
    }

    /**
     * @return array{
     *     tepat_waktu: int,
     *     terlambat: int,
     *     hadir_tanpa_label_waktu: int,
     *     total_hari_kehadiran: int,
     *     ketepatan_waktu_persen: int|null,
     *     active_months: int,
     *     first_date_label: string|null,
     *     last_date_label: string|null
     * }
     */
    private function collectAttendanceStats(int $studentId, string $startDate, string $endDate, string $timezone): array
    {
        $empty = [
            'tepat_waktu' => 0,
            'terlambat' => 0,
            'hadir_tanpa_label_waktu' => 0,
            'total_hari_kehadiran' => 0,
            'ketepatan_waktu_persen' => null,
            'active_months' => 0,
            'first_date_label' => null,
            'last_date_label' => null,
        ];

        if (! Schema::hasTable('absensi')) {
            return $empty;
        }

        $rows = DB::table('absensi')
            ->where('user_id', $studentId)
            ->whereDate('tanggal', '>=', $startDate)
            ->whereDate('tanggal', '<=', $endDate)
            ->orderBy('tanggal')
            ->get(['tanggal', 'status', 'jenis_dinas', 'status_dinas']);

        if ($rows->isEmpty()) {
            return $empty;
        }

        // Deduplikasi per tanggal agar tidak pernah menghitung satu hari dua kali
        $byDate = [];
        foreach ($rows as $row) {
            if (empty($row->tanggal)) {
                continue;
            }
            $dateKey = Carbon::parse($row->tanggal, $timezone)->format('Y-m-d');
            if ($dateKey < $startDate || $dateKey > $endDate) {
                continue;
            }

            $status = strtolower(trim((string) ($row->status ?? '')));
            $approvedDinas = ! empty($row->jenis_dinas) && strtolower(trim((string) ($row->status_dinas ?? ''))) === 'disetujui';

            if (! isset($byDate[$dateKey])) {
                $byDate[$dateKey] = null;
            }

            // Prioritas label waktu per hari: tepat_waktu > terlambat > hadir_umum
            if ($status === 'tepat_waktu') {
                $byDate[$dateKey] = 'tepat_waktu';
            } elseif ($status === 'terlambat' && $byDate[$dateKey] !== 'tepat_waktu') {
                $byDate[$dateKey] = 'terlambat';
            } elseif (($status === 'hadir' || $approvedDinas) && $byDate[$dateKey] === null) {
                $byDate[$dateKey] = 'hadir';
            }
        }

        $tepatWaktu = 0;
        $terlambat = 0;
        $hadirTanpaLabel = 0;
        $attendedDates = [];
        $months = [];

        foreach ($byDate as $dateKey => $classification) {
            if ($classification === null) {
                continue;
            }

            $attendedDates[] = $dateKey;
            $months[substr($dateKey, 0, 7)] = true;

            if ($classification === 'tepat_waktu') {
                $tepatWaktu++;
            } elseif ($classification === 'terlambat') {
                $terlambat++;
            } else {
                $hadirTanpaLabel++;
            }
        }

        $totalHari = $tepatWaktu + $terlambat + $hadirTanpaLabel;
        $labeledTotal = $tepatWaktu + $terlambat;
        $onTimePercent = $labeledTotal > 0 ? (int) round(($tepatWaktu / $labeledTotal) * 100) : null;

        sort($attendedDates);
        $firstLabel = $attendedDates !== []
            ? Carbon::parse($attendedDates[0], $timezone)->locale('id')->translatedFormat('d F Y')
            : null;
        $lastLabel = $attendedDates !== []
            ? Carbon::parse($attendedDates[count($attendedDates) - 1], $timezone)->locale('id')->translatedFormat('d F Y')
            : null;

        return [
            'tepat_waktu' => $tepatWaktu,
            'terlambat' => $terlambat,
            'hadir_tanpa_label_waktu' => $hadirTanpaLabel,
            'total_hari_kehadiran' => $totalHari,
            'ketepatan_waktu_persen' => $onTimePercent,
            'active_months' => count($months),
            'first_date_label' => $firstLabel,
            'last_date_label' => $lastLabel,
        ];
    }

    /**
     * @return array{
     *     total_jurnal: int,
     *     active_jurnal_days: int,
     *     pengetahuan_baru_count: int,
     *     top_activities: array<int, string>,
     *     sanitized_excerpts: array<int, string>,
     *     photos: array<int, array{journal_id: int, url: string, date_label: string, excerpt: string}>
     * }
     */
    private function collectJournalStats(int $studentId, string $startDate, string $endDate, string $timezone, int $maxPhotos): array
    {
        $empty = [
            'total_jurnal' => 0,
            'active_jurnal_days' => 0,
            'pengetahuan_baru_count' => 0,
            'top_activities' => [],
            'sanitized_excerpts' => [],
            'photos' => [],
        ];

        if (! Schema::hasTable('jurnals')) {
            return $empty;
        }

        $rows = DB::table('jurnals')
            ->where('user_id', $studentId)
            ->whereDate('tgl', '>=', $startDate)
            ->whereDate('tgl', '<=', $endDate)
            ->orderBy('tgl')
            ->orderBy('id')
            ->get(['id', 'tgl', 'uraian', 'foto', 'is_pengetahuan_baru']);

        if ($rows->isEmpty()) {
            return $empty;
        }

        $dates = [];
        $wordCounts = [];
        $bigramCounts = [];
        $pengetahuanBaru = 0;
        $validPhotos = [];
        $sanitizedExcerpts = [];

        foreach ($rows as $row) {
            if (! empty($row->tgl)) {
                $dateKey = Carbon::parse($row->tgl, $timezone)->format('Y-m-d');
                if ($dateKey >= $startDate && $dateKey <= $endDate) {
                    $dates[$dateKey] = true;
                }
            }

            if (! empty($row->is_pengetahuan_baru)) {
                $pengetahuanBaru++;
            }

            $uraian = trim((string) ($row->uraian ?? ''));
            if ($uraian !== '') {
                $this->accumulateActivityTerms($uraian, $wordCounts, $bigramCounts);

                if (count($sanitizedExcerpts) < 3) {
                    $cleanExcerpt = $this->sanitizeJournalTextForAi($uraian);
                    if ($cleanExcerpt !== '') {
                        $sanitizedExcerpts[] = $cleanExcerpt;
                    }
                }
            }

            $fotoRel = is_string($row->foto) ? trim($row->foto) : '';
            if ($fotoRel !== '' && $this->resolveSafePhotoPath($fotoRel) !== null) {
                $dateLabel = ! empty($row->tgl)
                    ? Carbon::parse($row->tgl, $timezone)->locale('id')->translatedFormat('d F Y')
                    : '2026';

                $caption = $uraian !== ''
                    ? $this->truncatePlainText($uraian, 88)
                    : 'Dokumentasi kegiatan PKL';

                $validPhotos[] = [
                    'journal_id' => (int) $row->id,
                    'url' => route('siswa.recap-2026.photo', ['journalId' => (int) $row->id]),
                    'date_label' => $dateLabel,
                    'excerpt' => $caption,
                ];
            }
        }

        $topActivities = $this->pickTopActivities($wordCounts, $bigramCounts);
        $selectedPhotos = $this->sampleEvenly($validPhotos, $maxPhotos);

        return [
            'total_jurnal' => $rows->count(),
            'active_jurnal_days' => count($dates),
            'pengetahuan_baru_count' => $pengetahuanBaru,
            'top_activities' => $topActivities,
            'sanitized_excerpts' => $sanitizedExcerpts,
            'photos' => $selectedPhotos,
        ];
    }

    /**
     * @param  array<string, int>  $wordCounts
     * @param  array<string, int>  $bigramCounts
     */
    private function accumulateActivityTerms(string $text, array &$wordCounts, array &$bigramCounts): void
    {
        $normalized = mb_strtolower($text, 'UTF-8');
        $normalized = (string) preg_replace('/https?:\/\/\S+|www\.\S+/iu', ' ', $normalized);
        $normalized = (string) preg_replace('/[^\p{L}\s]+/u', ' ', $normalized);
        $tokens = preg_split('/\s+/u', trim($normalized), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $filtered = [];
        foreach ($tokens as $tok) {
            if (mb_strlen($tok, 'UTF-8') < 4) {
                continue;
            }
            if (in_array($tok, self::STOPWORDS, true)) {
                continue;
            }
            $filtered[] = $tok;
            $wordCounts[$tok] = ($wordCounts[$tok] ?? 0) + 1;
        }

        $count = count($filtered);
        for ($i = 0; $i < $count - 1; $i++) {
            $a = $filtered[$i];
            $b = $filtered[$i + 1];
            if ($a === $b) {
                continue;
            }
            $phrase = $a.' '.$b;
            $bigramCounts[$phrase] = ($bigramCounts[$phrase] ?? 0) + 1;
        }
    }

    /**
     * @param  array<string, int>  $wordCounts
     * @param  array<string, int>  $bigramCounts
     * @return array<int, string>
     */
    private function pickTopActivities(array $wordCounts, array $bigramCounts): array
    {
        arsort($bigramCounts);
        arsort($wordCounts);

        $results = [];
        $usedWords = [];

        foreach ($bigramCounts as $phrase => $cnt) {
            if ($cnt < 2) {
                break;
            }
            $results[] = mb_convert_case($phrase, MB_CASE_TITLE, 'UTF-8');
            foreach (explode(' ', $phrase) as $w) {
                $usedWords[$w] = true;
            }
            if (count($results) >= 3) {
                break;
            }
        }

        foreach ($wordCounts as $word => $cnt) {
            if ($cnt < 2) {
                break;
            }
            if (isset($usedWords[$word])) {
                continue;
            }
            $results[] = mb_convert_case($word, MB_CASE_TITLE, 'UTF-8');
            if (count($results) >= 4) {
                break;
            }
        }

        return $results;
    }

    /**
     * Memastikan file foto jurnal benar-benar ada di disk dan berada dalam direktori public/uploads/jurnals.
     *
     * @return array{path: string, mime: string}|null
     */
    private function resolveSafePhotoPath(string $relativePath): ?array
    {
        $normalized = str_replace('\\', '/', trim($relativePath));
        $normalized = ltrim($normalized, '/');

        if (
            $normalized === ''
            || str_contains($normalized, "\0")
            || str_contains($normalized, '..')
            || str_starts_with($normalized, 'http://')
            || str_starts_with($normalized, 'https://')
            || ! str_starts_with($normalized, 'uploads/jurnals/')
        ) {
            return null;
        }

        $baseRoot = realpath(public_path('uploads/jurnals'));
        if ($baseRoot === false || ! is_dir($baseRoot)) {
            return null;
        }

        $fileName = substr($normalized, strlen('uploads/jurnals/'));
        if ($fileName === '' || str_contains($fileName, '/')) {
            return null;
        }

        $fullPath = realpath($baseRoot.DIRECTORY_SEPARATOR.$fileName);
        if (
            $fullPath === false
            || ! is_file($fullPath)
            || ! str_starts_with($fullPath, $baseRoot.DIRECTORY_SEPARATOR)
        ) {
            return null;
        }

        $info = @getimagesize($fullPath);
        $mime = is_array($info) && isset($info['mime']) ? (string) $info['mime'] : '';
        if (! in_array($mime, ['image/jpeg', 'image/png', 'image/webp', 'image/gif'], true)) {
            return null;
        }

        return [
            'path' => $fullPath,
            'mime' => $mime,
        ];
    }

    /**
     * @param  array<int, array<string, mixed>>  $items
     * @return array<int, array<string, mixed>>
     */
    private function sampleEvenly(array $items, int $limit): array
    {
        $total = count($items);
        if ($total <= $limit) {
            return $items;
        }

        if ($limit === 1) {
            return [$items[0]];
        }

        $picked = [];
        for ($i = 0; $i < $limit; $i++) {
            $idx = (int) round(($i * ($total - 1)) / ($limit - 1));
            $picked[] = $items[$idx];
        }

        return $picked;
    }

    /**
     * @param  array<string, mixed>  $attendance
     * @param  array<string, mixed>  $journals
     */
    private function buildAttendanceNarrative(array $attendance, array $journals): string
    {
        $tw = (int) $attendance['tepat_waktu'];
        $tl = (int) $attendance['terlambat'];
        $total = (int) $attendance['total_hari_kehadiran'];
        $pct = $attendance['ketepatan_waktu_persen'];

        if ($total === 0) {
            return $journals['total_jurnal'] > 0
                ? 'Belum ada catatan kehadiran yang terekam sepanjang 2026, namun langkahmu tetap terlihat lewat catatan jurnal PKL.'
                : 'Belum ada catatan kehadiran yang terekam sepanjang tahun 2026.';
        }

        if ($tw > 0 && $tl === 0) {
            return "Dari {$total} hari kehadiran yang tercatat, seluruh catatan waktumu hadir tepat waktu. Disiplin yang luar biasa.";
        }

        if ($tw > 0 && $tl > 0) {
            if ($pct !== null && $pct >= 80) {
                return "{$pct}% dari catatan kehadiran berlabel waktu kamu tercapai tepat waktu. Ritme yang terjaga di tengah dinamika PKL.";
            }

            return "Meski sempat mengalami {$tl} kali keterlambatan, kamu tetap hadir dan melangkah di {$total} hari kehadiran yang tercatat.";
        }

        if ($tw === 0 && $tl > 0) {
            return "Tercatat {$tl} hari keterlambatan dari {$total} hari kehadiran sepanjang 2026. Tetap semangat menata ritme dan terus berkembang.";
        }

        return "Sebanyak {$total} hari kehadiran telah tercatat sepanjang 2026 tanpa label tepat waktu atau terlambat.";
    }

    /**
     * @param  array<string, mixed>  $journals
     */
    private function buildJournalNarrative(array $journals): string
    {
        $total = (int) $journals['total_jurnal'];
        $days = (int) $journals['active_jurnal_days'];

        if ($total === 0) {
            return 'Belum ada entri jurnal PKL yang tercatat selama tahun 2026. Setiap proses tetap punya nilainya.';
        }

        if ($total === 1) {
            return 'Satu catatan jurnal PKL sudah tertulis di tahun 2026 — awal yang baik untuk merekam pengalaman kerja.';
        }

        if ($days > 0 && $days !== $total) {
            return "Kamu mendokumentasikan {$total} catatan aktivitas yang tersebar di {$days} hari berbeda selama 2026.";
        }

        return "Kamu telah menuliskan {$total} catatan pengalaman PKL sepanjang tahun 2026.";
    }

    private function sanitizeJournalTextForAi(string $text): string
    {
        $clean = strip_tags($text);
        $clean = (string) preg_replace('/[A-Z0-9._%+\-]+@[A-Z0-9.\-]+\.[A-Z]{2,}/i', '[email]', $clean);
        $clean = (string) preg_replace('/\b(?:\+?62|0)\d[\d\s\-]{7,15}\b/', '[kontak]', $clean);
        $clean = (string) preg_replace('/\b\d{8,}\b/', '[angka]', $clean);
        $clean = (string) preg_replace('/\s+/u', ' ', trim($clean));

        return $this->truncatePlainText($clean, 120);
    }

    private function truncatePlainText(string $text, int $maxLen): string
    {
        $clean = trim((string) preg_replace('/\s+/u', ' ', strip_tags($text)));
        if (mb_strlen($clean, 'UTF-8') <= $maxLen) {
            return $clean;
        }

        return rtrim(mb_substr($clean, 0, $maxLen - 1, 'UTF-8')).'…';
    }

    private function resolveDisplayName(User $student): string
    {
        $name = trim((string) ($student->name ?? ''));

        return $name !== '' ? $name : 'Siswa PKL';
    }
}
