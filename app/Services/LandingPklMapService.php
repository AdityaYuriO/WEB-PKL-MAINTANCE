<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LandingPklMapService
{
    /**
     * Mengambil titik persebaran IDUKA siswa aktif teragregasi tanpa data pribadi siswa.
     *
     * @return array{
     *     locations: array<int, array{nama: string, alamat: string|null, lat: float, lng: float, jumlah_siswa: int}>,
     *     total_lokasi: int,
     *     total_siswa_terpetakan: int
     * }
     */
    public function getActiveDistribution(): array
    {
        if (! Schema::hasTable('users') || ! Schema::hasTable('idukas')) {
            return [
                'locations' => [],
                'total_lokasi' => 0,
                'total_siswa_terpetakan' => 0,
            ];
        }

        $rows = DB::table('users as u')
            ->join('idukas as i', 'i.id', '=', 'u.iduka_id')
            ->where('u.role', 'siswa')
            ->where('u.status', 'aktif')
            ->whereNotNull('i.latitude')
            ->whereNotNull('i.longitude')
            ->whereBetween('i.latitude', [-90, 90])
            ->whereBetween('i.longitude', [-180, 180])
            ->whereRaw('NOT (i.latitude = 0 AND i.longitude = 0)')
            ->select([
                'i.id',
                'i.nama',
                'i.alamat',
                'i.latitude',
                'i.longitude',
                DB::raw('COUNT(u.id) as jumlah_siswa'),
            ])
            ->groupBy('i.id', 'i.nama', 'i.alamat', 'i.latitude', 'i.longitude')
            ->orderByDesc('jumlah_siswa')
            ->get();

        $locations = [];
        $totalStudents = 0;

        foreach ($rows as $row) {
            $lat = is_numeric($row->latitude) ? (float) $row->latitude : null;
            $lng = is_numeric($row->longitude) ? (float) $row->longitude : null;
            if ($lat === null || $lng === null || ($lat === 0.0 && $lng === 0.0)) {
                continue;
            }

            if ($lat < -90.0 || $lat > 90.0 || $lng < -180.0 || $lng > 180.0) {
                continue;
            }

            $count = (int) $row->jumlah_siswa;
            if ($count <= 0) {
                continue;
            }

            $cleanAlamat = $this->sanitizeAddress($row->alamat ?? null);
            $locations[] = [
                'nama' => trim((string) $row->nama),
                'alamat' => $cleanAlamat,
                'lat' => round($lat, 7),
                'lng' => round($lng, 7),
                'jumlah_siswa' => $count,
            ];
            $totalStudents += $count;
        }

        return [
            'locations' => $locations,
            'total_lokasi' => count($locations),
            'total_siswa_terpetakan' => $totalStudents,
        ];
    }

    private function sanitizeAddress(mixed $raw): ?string
    {
        if (! is_string($raw)) {
            return null;
        }

        $trimmed = trim(preg_replace('/\s+/', ' ', $raw) ?? '');
        if ($trimmed === '' || $trimmed === '0' || $trimmed === '-') {
            return null;
        }

        return $trimmed;
    }
}
