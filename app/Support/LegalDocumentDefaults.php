<?php

namespace App\Support;

class LegalDocumentDefaults
{
    public const SLUG_TERMS = 'ketentuan-layanan';

    public const SLUG_PRIVACY = 'kebijakan-privasi';

    /**
     * @return array<int, string>
     */
    public static function slugs(): array
    {
        return [
            self::SLUG_TERMS,
            self::SLUG_PRIVACY,
        ];
    }

    /**
     * @return array<string, array{slug: string, title: string, content_markdown: string}>
     */
    public static function all(): array
    {
        return [
            self::SLUG_TERMS => [
                'slug' => self::SLUG_TERMS,
                'title' => 'Ketentuan Layanan',
                'content_markdown' => self::termsMarkdown(),
            ],
            self::SLUG_PRIVACY => [
                'slug' => self::SLUG_PRIVACY,
                'title' => 'Kebijakan Privasi',
                'content_markdown' => self::privacyMarkdown(),
            ],
        ];
    }

    /**
     * @return array{slug: string, title: string, content_markdown: string}|null
     */
    public static function find(string $slug): ?array
    {
        return self::all()[$slug] ?? null;
    }

    private static function termsMarkdown(): string
    {
        return <<<'MD'
Ketentuan Layanan ini mengatur penggunaan platform **TATA RIKSA K-ONE (WEBPKL)** milik **SMK Negeri 1 Kawali** yang beralamat di Jl. Talagasari No. 35, Kawalimukti, Kabupaten Ciamis, Jawa Barat 46253. Dengan mengakses atau menggunakan aplikasi ini, baik sebagai pengunjung maupun pengguna terdaftar, Anda memahami dan menyetujui ketentuan yang tercantum di bawah ini.

## 1. Ketentuan Umum Penggunaan Akun dan Akses Berdasarkan Role

1. TATA RIKSA K-ONE (WEBPKL) merupakan platform resmi pengelolaan kegiatan Praktik Kerja Lapangan (PKL) SMK Negeri 1 Kawali.
2. Halaman beranda, informasi sebaran lokasi PKL teragregasi, formulir pendaftaran siswa melalui tautan resmi, halaman login, dokumen hukum ini, serta layanan Pusat Bantuan publik dapat diakses tanpa masuk ke akun.
3. Fitur operasional internal hanya dapat diakses menggunakan akun terdaftar sesuai peran (*role*) yang ditetapkan sekolah, meliputi:
   - **Siswa** (status aktif dan status alumni),
   - **Guru** (termasuk peran pembimbing),
   - **Kaprog** (Kepala Program / Konsentrasi Keahlian),
   - **Hubin** (Hubungan Industri),
   - **IDUKA** (Dunia Usaha dan Dunia Industri mitra PKL),
   - **Persuratan**,
   - **PPKL**,
   - **Orang Tua**,
   - **Pengurus Sekolah (`psekolah`)**,
   - **Kepala Sekolah (`kepsek`)**,
   - **Pendamping**, dan
   - **Administrator**.
4. Pengguna non-Hubin yang ditunjuk dan diaktifkan secara khusus oleh Hubin dapat memperoleh akses ke Panel Customer Service (CS) Pusat Bantuan (`/cs/help-center`) tanpa mengubah peran asli akunnya.
5. Setiap pengguna hanya diperkenankan mengakses fitur dan data yang sesuai dengan kewenangannya. Percobaan mengakses halaman, endpoint, atau data milik pengguna maupun peran lain dilarang.

## 2. Hak dan Kewajiban Pengguna

### a. Siswa
- Berhak mengakses fitur PKL sesuai status akun aktif, seperti pengajuan/usulan tempat PKL, pencatatan absensi, pengisian jurnal harian, informasi pembimbingan, penilaian, dan Pusat Bantuan.
- Wajib mengisi data pribadi, data orang tua/wali, pengajuan PKL, absensi, dan jurnal kegiatan dengan benar serta dapat dipertanggungjawabkan.
- Wajib menjaga kerahasiaan akun dan mematuhi tata tertib sekolah maupun ketentuan di lokasi IDUKA.

### b. Guru, Pembimbing, dan Kaprog
- Berhak melihat dan mengelola siswa bimbingan atau program keahliannya sesuai kewenangan, termasuk konfirmasi absensi, persetujuan jurnal, pengajuan/usulan, pemindahan PKL, dan penilaian.
- Wajib memproses konfirmasi, pemantauan, dan penilaian secara objektif serta hanya pada cakupan siswa yang menjadi tanggung jawabnya.

### c. Hubin
- Berhak mengelola data operasional PKL, tautan pendaftaran siswa, penugasan agen CS Pusat Bantuan, pemantauan tiket lintas agen, pengumuman terjadwal, dokumen Ketentuan Layanan dan Kebijakan Privasi, serta fitur Penghapusan Data Pribadi Alumni.
- Wajib memastikan pemberian akses agen CS, penayangan pengumuman, dan tindakan pembersihan data dilakukan sesuai prosedur resmi sekolah.

### d. IDUKA
- Berhak melihat siswa PKL yang ditempatkan di instansinya, mengonfirmasi kehadiran/izin/dinas/jurnal siswa terkait, mengelola hari libur IDUKA, memproses pengajuan pindah PKL terkait, serta memberikan penilaian instruktur.
- Wajib menggunakan data siswa semata-mata untuk kepentingan pelaksanaan, pengawasan, dan penilaian PKL.

### e. Pengguna Lainnya
- Peran **Persuratan**, **PPKL**, **Orang Tua**, **Pengurus Sekolah**, **Kepala Sekolah**, dan **Pendamping** wajib menggunakan akses masing-masing sesuai tugas koordinasi, pemantauan, administrasi persuratan, atau pengawasan PKL.
- **Administrator** bertanggung jawab atas pengelolaan akun aktif, pemantauan dan pencabutan sesi login, pengelolaan pengumuman, dokumen Ketentuan Layanan dan Kebijakan Privasi, serta pembersihan data pribadi alumni sesuai kewenangan teknis sekolah.

## 3. Pengisian dan Keakuratan Data

1. Pendaftaran akun siswa mandiri melalui tautan pendaftaran resmi yang diterbitkan Hubin wajib menggunakan token pendaftaran yang sah, belum kedaluwarsa, dan masih memiliki kuota.
2. Seluruh data yang dimasukkan ke dalam formulir WEBPKL—termasuk identitas diri, NIS/NIP, email pemulihan, konsentrasi keahlian, kelas, alamat, kontak, data orang tua/wali, lokasi IDUKA, absensi, dan jurnal—harus akurat, mutakhir, dan bukan milik pihak lain.
3. Pengguna tidak diperkenankan membuat pendaftaran ganda atau memanipulasi data kehadiran, lokasi koordinat, foto jurnal, maupun informasi pengajuan PKL.
4. Pengelola sekolah berhak meminta klarifikasi atau memperbaiki data administrasi apabila ditemukan ketidaksesuaian.

## 4. Penggunaan Fitur Layanan WEBPKL

1. **Pengajuan, Penempatan, dan Pemindahan PKL**: Pengajuan usulan IDUKA, pengajuan PKL, pemindahan tempat PKL, dan riwayat penempatan diproses melalui alur verifikasi Kaprog, Persuratan, Hubin, dan IDUKA sesuai status pengajuan.
2. **Absensi dan Hari Libur IDUKA**: Siswa mencatat kehadiran masuk/pulang, izin, atau dinas dengan data waktu, keterangan, dan informasi lokasi yang tersedia pada fitur absensi. Konfirmasi dilakukan oleh pihak IDUKA dan/atau pembimbing.
3. **Jurnal PKL**: Siswa wajib menguraikan kegiatan PKL secara jujur, termasuk waktu pelaksanaan dan lampiran foto kegiatan bila digunakan. Pembimbing dan IDUKA berhak menyetujui atau menolak jurnal disertai catatan.
4. **Pembimbingan, Penilaian, dan Nilai Akhir**: Guru pembimbing dan instruktur IDUKA menggunakan modul penilaian sesuai tujuan pembelajaran dan indikator yang tersedia di sistem.
5. **Persuratan dan Pengumuman**: Fitur persuratan digunakan untuk penyusunan dan pencetakan dokumen resmi PKL (seperti surat pengantar dan surat balasan). Fitur **Pusat Pengumuman** (Popup dan Alert) hanya digunakan oleh Hubin dan Administrator untuk menyampaikan informasi resmi sesuai jadwal dan target peran.
6. **Peta Sebaran PKL Publik**: Halaman beranda hanya menampilkan titik lokasi IDUKA yang memiliki siswa PKL berstatus aktif beserta jumlah agregat siswa, tanpa menampilkan identitas pribadi siswa.

## 5. Komunikasi Melalui Pusat Bantuan

1. Layanan **Pusat Bantuan (Help Center)** terdiri atas daftar FAQ serta fitur tiket/percakapan dengan agen Customer Service (CS).
2. Pengunjung yang belum masuk ke akun (melalui halaman beranda atau login) dapat mengirim pertanyaan sebagai pengirim **Anonim**. Pengunjung tidak perlu memasukkan identitas akun untuk menggunakan saluran publik ini.
3. Pengguna dilarang mengirimkan pesan yang mengandung unsur penghinaan, ancaman, konten tidak pantas, spam, upaya penipuan, tautan berbahaya, atau data pribadi sensitif pihak lain tanpa izin.
4. Lampiran foto yang dikirim dalam percakapan wajib berformat **JPEG, PNG, atau WebP** dengan ukuran maksimal **5 MB**, dan harus berkaitan dengan kendala yang dilaporkan.
5. Agen CS dapat mengedit atau membatalkan pesannya sendiri, serta siswa, agen CS, maupun pengunjung anonim dapat menghapus pesan miliknya sendiri sesuai batasan aplikasi.
6. Balasan agen CS dapat dikirim melalui Panel CS web maupun bot Telegram resmi **@tatariksakone_bot** bagi agen CS yang telah menghubungkan akun Telegramnya.

## 6. Keamanan Akun dan Tanggung Jawab Pengguna

1. Pengguna bertanggung jawab menjaga kerahasiaan kata sandi, kode OTP pemulihan, *recovery codes*, dan perangkat yang digunakan untuk masuk ke akun WEBPKL.
2. Kata sandi akun diverifikasi menggunakan mekanisme *hashing* Bcrypt atau Argon2 yang valid. Akun dengan format kata sandi tidak valid atau rusak tidak diperkenankan masuk hingga dipulihkan melalui prosedur resmi sekolah.
3. Pengguna dapat mengaktifkan fitur keamanan tambahan secara mandiri melalui menu **Keamanan Akun**:
   - **Two-Factor Authentication (2FA)** menggunakan aplikasi Google Authenticator dengan kode *recovery* sekali pakai dan opsi mempercayai perangkat hingga 30 hari.
   - **Passkey / Login Biometrik (WebAuthn)** pada perangkat dan peramban yang mendukung.
4. Fitur **Lupa Password** melalui email menggunakan kode OTP 6 digit yang berlaku 5 menit dan sekali pakai. Administrator juga dapat menerbitkan tautan reset kata sandi sekali pakai yang berlaku 60 menit untuk satu akun aktif tanpa melihat kata sandi lama maupun baru pengguna.
5. Fitur opsional **Ingat NIS/NIP** hanya menyimpan identitas NIS/NIP pada peramban lokal perangkat pengguna (tidak menyimpan kata sandi atau token sesi). Jangan mengaktifkan fitur ini pada perangkat bersama.
6. Jika menduga terjadi akses tidak sah, pengguna wajib segera mengganti kata sandi, mencabut perangkat terpercaya atau *passkey* di menu Keamanan Akun, lalu menghubungi Pusat Bantuan atau pengelola sekolah.

## 7. Pembatasan Akses, Status Alumni, dan Penyalahgunaan Layanan

1. **Status Alumni**: Siswa yang telah dinyatakan lulus dan berubah status menjadi **alumni** tidak lagi memperoleh akses ke dashboard, menu, dan fitur operasional siswa. Saat masuk, akun alumni akan diarahkan ke halaman khusus Alumni.
2. **Pembatasan dan Penonaktifan Akun**: Pengelola sekolah dapat membatasi akses, mencabut sesi login aktif (*force logout*), atau menonaktifkan akun apabila masa tugas/belajar berakhir, ditemukan pelanggaran ketentuan, atau terdapat kebutuhan keamanan sistem.
3. **Akses Agen CS**: Hubin berhak mencabut atau menonaktifkan akses Panel CS dari agen non-Hubin sewaktu-waktu dan mengalihkan tiket aktif ke agen lain tanpa menghapus riwayat percakapan.
4. **Penyalahgunaan Layanan**: Segala tindakan manipulasi data, gangguan ketersediaan layanan, percobaan penerobosan otorisasi, unggahan berkas berbahaya, atau penyebaran konten melanggar hukum akan ditindak sesuai kebijakan sekolah dan ketentuan peraturan perundang-undangan yang berlaku.

## 8. Perubahan Ketentuan dan Ketentuan Penutup

1. SMK Negeri 1 Kawali melalui Hubin dan/atau Administrator dapat memperbarui Ketentuan Layanan ini sewaktu-waktu mengikuti perkembangan fitur, prosedur PKL, atau kebutuhan tata kelola aplikasi.
2. Setiap perubahan yang diterbitkan langsung berlaku pada halaman publik ini disertai pembaruan tanggal **Terakhir diperbarui**.
3. Pertanyaan mengenai ketentuan penggunaan layanan dapat disampaikan melalui fitur **Pusat Bantuan** pada aplikasi atau melalui kontak resmi sekolah:
   - **Alamat**: Jl. Talagasari No. 35, Kawalimukti, Kab. Ciamis, Jawa Barat 46253
   - **Telepon**: (0265) 791727
   - **Email**: smkn1kawali@gmail.com
MD;
    }

    private static function privacyMarkdown(): string
    {
        return <<<'MD'
Kebijakan Privasi ini menjelaskan secara transparan bagaimana **TATA RIKSA K-ONE (WEBPKL)** milik **SMK Negeri 1 Kawali** mengumpulkan, menggunakan, menyimpan, membatasi akses, dan mengelola data pribadi berdasarkan fitur yang benar-benar diterapkan pada aplikasi saat ini.

## 1. Jenis Data yang Dikumpulkan

Berdasarkan formulir, tabel, dan fitur yang berjalan pada WEBPKL, data yang dikelola mencakup:

### a. Data Akun dan Autentikasi
- Nama, NIS/NIP, email, *hash* kata sandi, peran (*role*), status akun (`aktif` atau `alumni`), tahun lulus, foto profil, tahun ajaran, kelas, konsentrasi keahlian, relasi IDUKA, dan relasi pembimbing.
- Informasi keamanan opsional yang diaktifkan pengguna: *secret* 2FA (disimpan terenkripsi), *hash* kode *recovery* sekali pakai, *hash* token perangkat terpercaya 30 hari, serta kredensial WebAuthn/Passkey (`credential_id`, `public_key`, *signature counter*, transport, label perangkat). **WEBPKL tidak pernah menyimpan sidik jari, wajah, atau data biometrik mentah.**
- Status login melalui aplikasi PWA (*standalone*) menggunakan *hash* kunci perangkat (`device_key_hash`), token reset/OTP dalam bentuk *hash*, serta metadata sesi login aktif sesuai driver sesi yang berjalan.

### b. Data Pribadi Siswa dan Orang Tua/Wali
- Data pribadi siswa pada modul data diri dan persuratan (alamat, nomor HP, jenis kelamin, agama, tempat/tanggal lahir, email, kelas, konsentrasi keahlian, tahun ajaran).
- Data orang tua/wali yang diinput pada formulir data pribadi siswa (nama ayah/ibu/wali, NIK, tempat/tanggal lahir, pekerjaan, email orang tua, nomor telepon, nama dan file tanda tangan orang tua jika diunggah).
- Alamat IP perangkat saat siswa mendaftar mandiri melalui tautan pendaftaran resmi (`student_registration_usages.ip_address`).

### c. Data Guru, IDUKA, dan Kegiatan PKL
- Data guru/pembimbing (nama, NIK, NIP, email, tempat/tanggal lahir, jenis kelamin, alamat, nomor HP, konsentrasi keahlian).
- Data IDUKA (nama instansi, nama/NIP/kontak pimpinan, alamat, bidang industri, informasi kerja sama, kuota, koordinat lokasi dan radius absensi, jam kerja, hari libur).
- Data pelaksanaan PKL: usulan IDUKA, pengajuan PKL, pencetakan dokumen, riwayat penempatan dan pemindahan PKL, absensi (tanggal, jam masuk/pulang, status, koordinat latitude/longitude dan lokasi absensi, keterangan izin/sakit/dinas), jurnal PKL (uraian kegiatan, jam, foto kegiatan bila diunggah, status validasi), serta data penilaian dan nilai akhir.

### d. Data Komunikasi dan Lampiran Pusat Bantuan
- Untuk pengguna login: identitas tiket (nama, NIS/NIP, email bila tersedia), subjek, kategori, isi pesan, status tiket, waktu aktivitas, dan lampiran foto (bila diunggah).
- Untuk pengunjung publik tanpa login: nama pengirim ditampilkan sebagai **Anonim** tanpa mengambil identitas akun dari sesi login. Identitas sesi tiket publik disimpan di penyimpanan lokal peramban (`localStorage`) dan dilindungi token akses bertanda tangan HMAC agar pengunjung hanya dapat membaca atau membalas tiket miliknya sendiri.
- Bagi agen CS yang menghubungkan Telegram secara sukarela: ID chat Telegram dan catatan pengiriman pesan melalui bot **@tatariksakone_bot**.

## 2. Tujuan Pengumpulan dan Penggunaan Data

Data digunakan untuk mendukung pelaksanaan dan administrasi resmi PKL SMK Negeri 1 Kawali, meliputi:
- Autentikasi pengguna, pemulihan kata sandi, pencegahan akses tidak sah, dan pengelolaan sesi.
- Pengelolaan pendaftaran siswa, pengajuan serta penempatan PKL, dan pemetaan lokasi IDUKA teragregasi pada beranda publik (tanpa menampilkan identitas pribadi siswa).
- Pencatatan, konfirmasi, dan rekapitulasi absensi serta jurnal kegiatan PKL.
- Pembimbingan, penilaian akhir, penerbitan surat pengantar/balasan, dan penyampaian pengumuman resmi sesuai peran.
- Penanganan pertanyaan, pengaduan, atau kendala teknis melalui Pusat Bantuan.
- Pembersihan data pribadi alumni apabila dijalankan oleh pengelola yang berwenang.

## 3. Pengelolaan dan Pembatasan Akses Data

1. Akses terhadap data dibatasi berdasarkan peran (*role*) dan middleware otorisasi server: siswa hanya mengelola data pribadinya; guru/pembimbing dan IDUKA hanya mengakses siswa yang berada di bawah cakupan bimbingan atau penempatannya; Kaprog bekerja dalam cakupan program keahliannya.
2. Fitur pengelolaan **Pusat Pengumuman**, **Penghapusan Data Pribadi Alumni**, dan **Dokumen Legal** hanya dapat diakses oleh peran **Hubin** dan **Administrator**.
3. Pengelolaan sesi aktif dan pembuatan tautan reset kata sandi hanya dapat diakses oleh **Administrator**.
4. Pada layanan **Pusat Bantuan**, agen CS non-Hubin hanya dapat melihat dan membalas tiket yang ditugaskan kepadanya. Hubin dapat memantau tiket lintas agen tanpa otomatis mengambil alih balasan tiket milik agen lain.
5. Pengunjung publik tidak memiliki akses ke data pribadi siswa, guru, maupun isi tiket milik pengunjung lain.
6. WEBPKL tidak menggunakan data pribadi pengguna untuk tujuan komersial atau penjualan data kepada pihak ketiga. Penggunaan data bersama pihak IDUKA terbatas pada kebutuhan penempatan, pengawasan kehadiran/jurnal, dan penilaian PKL.

## 4. Praktik Keamanan yang Diterapkan

Langkah keamanan teknis yang benar-benar diterapkan pada kode aplikasi WEBPKL meliputi:
- **Kata sandi**: disimpan dan diverifikasi menggunakan *hashing* Bcrypt atau Argon2; login dengan kata sandi plaintext atau *hash* rusak ditolak.
- **OTP dan Tautan Reset Password**: kode OTP 6 digit (berlaku 5 menit, batas 5 percobaan, jeda kirim ulang 60 detik, maksimal 3 kali kirim ulang per 15 menit) serta token tautan reset dari Administrator (berlaku 60 menit, sekali pakai) disimpan dalam bentuk *hash*. Administrator tidak dapat melihat kata sandi lama maupun kata sandi baru pengguna.
- **2FA (Google Authenticator)**: *secret* TOTP disimpan terenkripsi menggunakan fasilitas enkripsi Laravel (`Crypt`), 8 *recovery codes* disimpan dalam bentuk *hash*, dan token perangkat terpercaya 30 hari disimpan dalam bentuk *hash*.
- **Passkey / WebAuthn**: memverifikasi *challenge*, *origin*, *RP ID*, tanda tangan kriptografi, dan *counter* di server tanpa menyimpan data biometrik mentah.
- **Penyimpanan Cookie dan Browser Lokal**: cookie sesi menggunakan atribut `http_only` dan `same_site: lax`. Fitur opsional "Ingat NIS/NIP" hanya menyimpan NIS/NIP di `localStorage` tanpa kata sandi atau token autentikasi. Aplikasi tidak menerapkan *end-to-end encryption* atas isi pesan percakapan maupun enkripsi isi file sesi secara bawaan (`session.encrypt` bernilai `false`).
- **Validasi Unggahan Media**: lampiran foto Pusat Bantuan divalidasi berdasarkan *magic byte* dan tipe MIME (JPEG, PNG, WebP) serta disimpan di penyimpanan privat server (*local disk*) dan hanya disajikan melalui rute terotorisasi atau bertanda tangan HMAC.

## 5. Penyimpanan, Masa Retensi, dan Penghapusan Data

Berikut praktik retensi dan penghapusan yang **terverifikasi** pada implementasi WEBPKL:
1. **Lampiran Foto Pusat Bantuan**: dijadwalkan dihapus otomatis oleh perintah `help-center:cleanup-media` yang dijalankan setiap jam bagi berkas yang telah melewati **48 jam** sejak diunggah. Penghapusan ini hanya menghapus berkas fisik dan metadata lampiran, sedangkan teks percakapan tetap tersimpan.
2. **Foto Jurnal PKL**: kode aplikasi memiliki rutinitas pembersihan berkas di `uploads/jurnals` yang berusia lebih dari **6 bulan**, namun pada konfigurasi penjadwalan Laravel (`Console/Kernel.php`) rutinitas tersebut saat ini tidak terdaftar sebagai tugas cron otomatis dan dipanggil melalui alur fitur jurnal terkait.
3. **Data Akun, Akademik, PKL, dan Riwayat Tiket**: selama belum dihapus atau dibersihkan oleh pengelola sekolah, data tersebut tetap tersimpan di database untuk kebutuhan administrasi, rekapitulasi, penilaian, dan histori sekolah. Tidak ada penghapusan otomatis berbasis durasi waktu untuk seluruh database.
4. **Sesi Login**: mengikuti konfigurasi `SESSION_LIFETIME` server (nilai bawaan kode adalah 120 menit waktu tidak aktif) dan dapat dicabut sewaktu-waktu oleh Administrator.
5. **Penghapusan Data Pribadi Alumni (Manual oleh Pengelola)**: WEBPKL menyediakan fitur khusus bagi **Hubin** dan **Administrator** untuk membersihkan data pribadi akun berstatus `alumni` secara manual (tidak berjalan otomatis saat kelulusan). Saat dijalankan, tindakan ini:
   - **Menghapus atau menganonimkan**: baris `data_pribadis` dan `data_pribadi_persuratans` siswa alumni (termasuk data identitas, kontak, dan data ayah/ibu/wali di tabel tersebut), `users.email` menjadi kosong (`NULL`), `users.profile_photo` (berkas dan kolom), `users.name` menjadi `"Alumni"`, nama/email kontak pada tiket dan pesan siswa di Pusat Bantuan menjadi `"Alumni"`, token reset password lama, serta alamat IP pendaftaran (`student_registration_usages.ip_address`).
   - **Mempertahankan**: akun login alumni (ID pengguna, NIS/NIP, *hash* kata sandi, peran `siswa`, status `alumni`, tahun lulus, kelas/konsentrasi keahlian/relasi), riwayat PKL/pengajuan/penilaian/nilai akhir/presensi/jurnal, konfigurasi 2FA dan Passkey yang terdaftar, serta akun terpisah peran `orangtua` maupun peran lainnya.
   - **Konsekuensi teknis**: setelah email alumni dikosongkan, fitur **Lupa Password via OTP email** tidak dapat digunakan pada akun tersebut hingga mendapatkan bantuan pemulihan dari pengelola sekolah.

## 6. Hak Pengguna dan Mekanisme Permintaan Bantuan

Sesuai fitur yang tersedia pada WEBPKL, pengguna dapat:
- Memperbarui atau melengkapi data profil/keamanan sesuai akses perannya (termasuk mengaktifkan/menonaktifkan 2FA, mencabut perangkat terpercaya, dan mendaftarkan atau menghapus *passkey* di menu **Keamanan Akun**).
- Menghapus pesan miliknya sendiri pada percakapan Pusat Bantuan (serta menghapus riwayat referensi tiket anonim dari `localStorage` peramban secara manual bagi pengunjung publik).
- Meminta koreksi data administrasi, bantuan pemulihan akun, atau informasi mengenai pengelolaan data pribadi (termasuk permohonan pembersihan data pribadi alumni bagi lulusan) kepada pengelola sekolah melalui **Pusat Bantuan** atau kontak resmi sekolah.

## 7. Perubahan Kebijakan dan Kontak

1. Kebijakan Privasi ini dapat diperbarui oleh Hubin dan/atau Administrator apabila terdapat perubahan fitur, mekanisme keamanan, atau praktik pengelolaan data pada WEBPKL.
2. Tanggal **Terakhir diperbarui** pada bagian atas halaman mencerminkan waktu penerbitan versi terbaru.
3. Pertanyaan, permintaan informasi, atau pengaduan terkait privasi dan data pribadi dapat disampaikan melalui fitur **Pusat Bantuan** di dalam aplikasi maupun kontak resmi berikut:
   - **Instansi**: SMK Negeri 1 Kawali (Pengelola TATA RIKSA K-ONE / WEBPKL)
   - **Alamat**: Jl. Talagasari No. 35, Kawalimukti, Kab. Ciamis, Jawa Barat 46253
   - **Telepon**: (0265) 791727
   - **Email**: smkn1kawali@gmail.com
MD;
    }
}
