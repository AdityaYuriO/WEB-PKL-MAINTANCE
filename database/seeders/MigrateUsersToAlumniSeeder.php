<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MigrateUsersToAlumniSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $targetKelasIds = range(1, 16);

        // Ambil semua user dengan kelas_id 1..16
        $users = User::whereIn('kelas_id', $targetKelasIds)
            ->with(['dataPribadi', 'kelas'])
            ->get();

        $totalUsers = $users->count();
        $this->command->info("Ditemukan {$totalUsers} siswa dengan kelas_id 1 s/d 16.");

        if ($totalUsers === 0) {
            $this->command->warn("Tidak ada user siswa yang perlu dipindahkan.");
            return;
        }

        DB::beginTransaction();

        try {
            $now = now();
            $alumniData = [];

            foreach ($users as $user) {
                $dp = $user->dataPribadi;

                // Format Jenis Kelamin (L/P)
                $jk = null;
                if ($dp && $dp->jk) {
                    if ($dp->jk === 'laki_laki' || strtolower($dp->jk) === 'l') {
                        $jk = 'L';
                    } elseif ($dp->jk === 'perempuan' || strtolower($dp->jk) === 'p') {
                        $jk = 'P';
                    }
                }

                // NIS
                $nis = !empty($user->nip) ? $user->nip : ($dp->nip ?? null);

                // No HP / Telepon
                $noHp = null;
                if ($dp) {
                    $noHp = !empty($dp->no_hp) ? $dp->no_hp : (!empty($dp->no_tlp) ? $dp->no_tlp : null);
                }

                // Angkatan
                $angkatan = !empty($user->tahun_ajaran) ? $user->tahun_ajaran : '2025/2026';

                // Konke ID
                $konkeId = $user->konke_id ?: ($user->kelas->konke_id ?? null);

                $alumniData[] = [
                    'user_id' => null,
                    'nis' => $nis,
                    'nisn' => null,
                    'nama' => $user->name,
                    'jk' => $jk,
                    'kelas_id' => $user->kelas_id,
                    'konke_id' => $konkeId,
                    'angkatan' => $angkatan,
                    'tahun_lulus' => '2026',
                    'no_hp' => $noHp,
                    'email' => $user->email,
                    'alamat' => $dp->alamat_siswa ?? null,
                    'status' => null,
                    'nama_instansi' => null,
                    'posisi' => null,
                    'keterangan' => null,
                    'foto' => $user->profile_photo ?? null,
                    'created_at' => $user->created_at ?: $now,
                    'updated_at' => $now,
                ];
            }

            // Insert ke tabel alumni per 100 baris
            foreach (array_chunk($alumniData, 100) as $chunk) {
                DB::table('alumni')->insert($chunk);
            }

            $this->command->info("Berhasil memasukkan {$totalUsers} data ke tabel alumni.");

            // Hapus dari tabel users
            $userIds = $users->pluck('id')->toArray();

            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            DB::table('users')->whereIn('id', $userIds)->delete();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            $this->command->info("Berhasil menghapus {$totalUsers} data dari tabel users.");

            DB::commit();
            $this->command->info("Proses pemindahan selesai dengan sukses!");

        } catch (\Exception $e) {
            DB::rollBack();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            $this->command->error("Terjadi kesalahan: " . $e->getMessage());
        }
    }
}
