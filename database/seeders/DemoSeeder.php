<?php

namespace Database\Seeders;

use App\Models\Tag;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

// Data contoh untuk tampilan. Jalankan: php artisan db:seed --class=DemoSeeder
class DemoSeeder extends Seeder
{
    private array $komentarUmum = [
        'Idenya keren banget, semoga bisa segera diwujudkan!',
        'Menarik! Saya pernah kepikiran hal serupa, tapi belum sejauh ini.',
        'Ini solusi yang dibutuhkan banyak orang di sekitar kita.',
        'Konsepnya jelas dan realistis. Dukung penuh!',
        'Boleh tahu estimasi biaya awalnya kira-kira berapa?',
        'Saya tertarik membantu di bagian desain. Kabari ya kalau butuh tim.',
        'Mantap, sudah cocok dijadikan proyek komunitas.',
        'Bagian yang paling saya suka itu pendekatannya yang sederhana tapi berdampak.',
        'Kalau diuji coba di skala kecil dulu kayaknya lebih aman.',
        'Terima kasih sudah berbagi, jadi dapat inspirasi baru.',
        'Wah, ini bisa dikembangkan jadi usaha juga.',
        'Semangat terus! Ditunggu perkembangannya.',
    ];

    private array $balasan = [
        'Terima kasih atas masukannya, sangat membantu!',
        'Betul sekali, saya akan pertimbangkan saran itu.',
        'Boleh banget, silakan ajukan kolaborasi lewat tombol di bawah ya.',
        'Siap, nanti saya perbarui deskripsinya.',
        'Terima kasih sudah mampir dan berkomentar.',
    ];

    public function run(): void
    {
        DB::transaction(fn () => $this->isi());
    }

    private function isi(): void
    {
        if (DB::table('users')->where('email', 'rina@demo.test')->exists()) {
            $this->command?->warn('Data demo sudah ada. Gunakan migrate:fresh --seed untuk mengulang.');

            return;
        }

        mt_srand(2026);
        $sandi = Hash::make('password123');
        $sekarang = now();

        // Pengguna
        $daftarUser = [
            ['Rina Putri Wulandari', 'rina_putri', 'rina@demo.test', 'Mahasiswa teknik yang suka mengutak-atik perangkat IoT.'],
            ['Budi Santoso', 'budi_santoso', 'budi@demo.test', 'Guru SD, percaya bahwa belajar harus menyenangkan.'],
            ['Citra Maharani', 'citra_maharani', 'citra@demo.test', 'Desainer grafis lepas dan pencinta aksara Nusantara.'],
            ['Dimas Pratama', 'dimas_pratama', 'dimas@demo.test', 'Pegiat lingkungan dan relawan bank sampah.'],
            ['Eka Lestari', 'eka_lestari', 'eka@demo.test', 'Ahli gizi, suka berbagi resep sehat dan hemat.'],
            ['Fajar Nugroho', 'fajar_nugroho', 'fajar@demo.test', 'Pengembang web dan pengajar kelas coding komunitas.'],
            ['Gita Anjani', 'gita_anjani', 'gita@demo.test', 'Pemilik usaha kecil, tertarik pada ekonomi kreatif.'],
            ['Hendra Wijaya', 'hendra_wijaya', 'hendra@demo.test', 'Insinyur energi terbarukan.'],
            ['Intan Permata', 'intan_permata', 'intan@demo.test', 'Seniman mural dan ilustrator.'],
            ['Joko Susilo', 'joko_susilo', 'joko@demo.test', 'Petani muda yang belajar pemasaran digital.'],
        ];
        $user = [];
        foreach ($daftarUser as $i => [$nama, $username, $email, $bio]) {
            $user[] = DB::table('users')->insertGetId([
                'nama' => $nama, 'username' => $username, 'email' => $email, 'password' => $sandi,
                'bio' => $bio, 'role' => 'member', 'is_active' => true,
                'created_at' => $sekarang->copy()->subDays(60 - $i), 'updated_at' => $sekarang,
            ]);
        }
        $nama = array_column($daftarUser, 0);
        $admin = DB::table('users')->where('role', 'admin')->value('id_user');

        // Kategori: nama => [ikon, warna awal, warna akhir]
        $kategori = [
            'Teknologi' => ['bi-cpu', '#2563EB', '#7C3AED'],
            'Lingkungan' => ['bi-tree', '#059669', '#2563EB'],
            'Pendidikan' => ['bi-book', '#7C3AED', '#DB2777'],
            'Kesehatan' => ['bi-heart-pulse', '#DC2626', '#7C3AED'],
            'Seni dan Desain' => ['bi-palette', '#D97706', '#7C3AED'],
            'Bisnis' => ['bi-graph-up-arrow', '#0891B2', '#2563EB'],
        ];
        $idKategori = [];
        foreach ($kategori as $nm => [$ikon]) {
            $idKategori[$nm] = DB::table('categories')->where('nama_kategori', $nm)->value('id_kategori')
                ?? DB::table('categories')->insertGetId([
                    'nama_kategori' => $nm, 'slug' => Str::slug($nm), 'ikon' => $ikon,
                    'deskripsi' => "Ide-ide seputar {$nm}.",
                ]);
        }

        // [kategori, judul, deskripsi, tag, indeks pemilik, status]
        $ide = [
            ['Teknologi', 'Penyiram Kebun Otomatis Berbasis Sensor Kelembapan', "Perangkat murah dengan sensor kelembapan tanah dan mikrokontroler yang menyiram tanaman hanya saat dibutuhkan.\n\nCocok untuk kebun rumah maupun lahan kecil, dan bisa dipantau lewat ponsel.", 'iot, pertanian, arduino', 0, 'published'],
            ['Teknologi', 'Aplikasi Pengingat Minum Obat untuk Lansia', "Aplikasi sederhana berhuruf besar yang mengingatkan jadwal obat dan mengirim pesan ke keluarga jika obat belum diminum.\n\nFokusnya kemudahan: satu layar, satu tombol.", 'kesehatan, aplikasi, lansia', 5, 'published'],
            ['Lingkungan', 'Bank Sampah Digital Tingkat RT', "Warga mencatat setoran sampah lewat ponsel dan saldonya bisa ditukar kebutuhan pokok.\n\nPengurus RT cukup memindai kode untuk menimbang dan mencatat.", 'sampah, komunitas, daur ulang', 3, 'published'],
            ['Lingkungan', 'Pot Tanaman dari Ampas Kopi', "Ampas kopi dari kafe dipadatkan dengan bahan alami menjadi pot yang bisa terurai.\n\nKafe mendapat solusi limbah, warga mendapat pot murah.", 'daur ulang, kopi, kreatif', 3, 'published'],
            ['Pendidikan', 'Kelas Coding Gratis di Perpustakaan Desa', "Kelas akhir pekan untuk anak SMP dengan materi dasar logika dan pemrograman visual.\n\nPerpustakaan menyediakan tempat, relawan menjadi pengajar.", 'coding, edukasi, desa', 5, 'published'],
            ['Pendidikan', 'Kartu Belajar Bahasa Daerah Interaktif', "Kartu bergambar dengan kode QR yang memutar pelafalan kata dalam bahasa daerah.\n\nDibuat agar anak-anak tertarik melestarikan bahasa leluhur.", 'bahasa daerah, budaya, edukasi', 1, 'published'],
            ['Kesehatan', 'Jalan Sehat Pagi di Kompleks Perumahan', "Kegiatan jalan santai mingguan dengan rute aman dan pos air minum.\n\nTerbuka untuk semua usia, termasuk lansia dan pengguna kursi roda.", 'olahraga, komunitas, sehat', 4, 'published'],
            ['Kesehatan', 'Menu Sehat Hemat untuk Anak Kos', "Kumpulan menu bergizi di bawah Rp15.000 per porsi dengan bahan yang mudah dicari.\n\nDilengkapi panduan belanja mingguan dan cara menyimpan bahan.", 'kuliner, sehat, mahasiswa', 4, 'published'],
            ['Seni dan Desain', 'Mural Edukasi di Tembok Sekolah', "Tembok sekolah dijadikan media belajar: peta, tabel periodik, hingga tokoh pahlawan.\n\nMural dikerjakan bersama siswa dan seniman lokal.", 'mural, seni, sekolah', 8, 'published'],
            ['Seni dan Desain', 'Tipografi Aksara Nusantara untuk Poster', "Seri huruf modern yang terinspirasi aksara Jawa, Bali, dan Lontara untuk kebutuhan desain poster dan kemasan.\n\nBisa dipakai gratis untuk proyek nonkomersial.", 'desain, aksara, tipografi', 2, 'published'],
            ['Bisnis', 'Marketplace Hasil Tani Langsung dari Petani', "Platform pemesanan sayur dan buah langsung dari kelompok tani tanpa perantara berlapis.\n\nPetani mendapat harga lebih baik, pembeli mendapat produk lebih segar.", 'tani, marketplace, ekonomi', 9, 'published'],
            ['Bisnis', 'Kopi Keliling Ramah Lingkungan dengan Sepeda Listrik', "Gerai kopi bergerak memakai sepeda listrik dan gelas yang bisa dipakai ulang.\n\nPelanggan membawa gelas sendiri dan mendapat potongan harga.", 'kopi, usaha, ramah lingkungan', 6, 'published'],
            ['Teknologi', 'Chatbot Layanan Informasi Kampus', "Chatbot yang menjawab pertanyaan jadwal, biaya kuliah, dan prosedur administrasi sepanjang hari.\n\nMengurangi antrean di loket dan mempercepat layanan.", 'chatbot, kampus, ai', 0, 'published'],
            ['Lingkungan', 'Panel Surya Mini untuk Lampu Jalan Gang', "Lampu gang bertenaga surya yang dibiayai iuran warga dan dirawat bergiliran.\n\nGang menjadi lebih aman tanpa menambah tagihan listrik.", 'energi, surya, komunitas', 7, 'published'],
            ['Teknologi', 'Sistem Antrean Puskesmas Lewat WhatsApp', "Pasien mengambil nomor antrean lewat WhatsApp dan mendapat pemberitahuan saat giliran hampir tiba.\n\nTidak perlu menunggu berjam-jam di ruang tunggu.", 'antrean, kesehatan, whatsapp', 6, 'pending'],
            ['Pendidikan', 'Perpustakaan Keliling Sepeda untuk Anak Desa', "Sepeda dengan rak buku yang berkeliling ke dusun terpencil setiap akhir pekan.\n\nRelawan membacakan cerita sambil membagikan buku pinjaman.", 'literasi, desa, relawan', 1, 'pending'],
            ['Bisnis', 'Investasi Cepat Kaya Tanpa Modal', "Ajak teman bergabung dan dapatkan keuntungan berlipat dalam seminggu.", 'investasi', 6, 'rejected'],
        ];

        $semuaTag = [];
        $idIde = [];
        $milik = [];
        $dibuat = [];

        foreach ($ide as $n => [$kat, $judul, $isi, $tags, $pemilik, $status]) {
            $slug = Str::slug($judul);
            $waktu = $sekarang->copy()->subDays(max(1, 40 - $n * 2))->subMinutes(mt_rand(0, 900));
            $gambar = $n % 5 === 4 ? null : $this->simpanSampul($slug, $judul, $kat, $kategori[$kat]);

            $id = DB::table('ideas')->insertGetId([
                'id_user' => $user[$pemilik], 'id_kategori' => $idKategori[$kat], 'judul' => $judul, 'slug' => $slug,
                'deskripsi' => $isi, 'gambar' => $gambar, 'status' => $status,
                'jumlah_view' => $status === 'published' ? mt_rand(120, 950) : 0,
                'created_at' => $waktu, 'updated_at' => $waktu,
            ]);
            $idIde[$n] = $id;
            $milik[$n] = $pemilik;
            $dibuat[$n] = $waktu;

            foreach (array_map('trim', explode(',', $tags)) as $tag) {
                $idTag = $semuaTag[$tag] ??= Tag::firstOrCreate(['nama_tag' => $tag])->id_tag;
                DB::table('idea_tags')->insert(['id_ide' => $id, 'id_tag' => $idTag]);
            }
        }

        // Interaksi pada ide yang dipublikasikan
        $terbit = array_keys(array_filter(array_column($ide, 5), fn ($s) => $s === 'published'));
        foreach ($terbit as $n) {
            $lain = array_values(array_diff(array_keys($user), [$milik[$n]]));
            shuffle($lain);

            foreach (array_slice($lain, 0, mt_rand(4, 9)) as $u) {
                DB::table('likes')->insert(['id_user' => $user[$u], 'id_ide' => $idIde[$n], 'created_at' => $this->acak($dibuat[$n])]);
                $this->notif($user[$milik[$n]], mt_rand(0, 1) ? 'suka' : 'suka', "{$nama[$u]} menyukai ide Anda: {$ide[$n][1]}", $idIde[$n], $dibuat[$n]);
            }

            shuffle($lain);
            foreach (array_slice($lain, 0, mt_rand(1, 4)) as $u) {
                DB::table('bookmarks')->insert(['id_user' => $user[$u], 'id_ide' => $idIde[$n], 'created_at' => $this->acak($dibuat[$n])]);
            }

            shuffle($lain);
            foreach (array_slice($lain, 0, mt_rand(2, 5)) as $u) {
                $waktuKomentar = $this->acak($dibuat[$n]);
                $induk = DB::table('comments')->insertGetId([
                    'id_ide' => $idIde[$n], 'id_user' => $user[$u], 'parent_id' => null,
                    'isi' => $this->komentarUmum[array_rand($this->komentarUmum)], 'created_at' => $waktuKomentar,
                ]);
                $this->notif($user[$milik[$n]], 'komentar', "{$nama[$u]} mengomentari ide: {$ide[$n][1]}", $idIde[$n], $waktuKomentar);

                if (mt_rand(1, 100) <= 60) {
                    $waktuBalas = Carbon::createFromTimestamp(min($sekarang->timestamp, $waktuKomentar->timestamp + mt_rand(600, 40000)));
                    DB::table('comments')->insert([
                        'id_ide' => $idIde[$n], 'id_user' => $user[$milik[$n]], 'parent_id' => $induk,
                        'isi' => $this->balasan[array_rand($this->balasan)], 'created_at' => $waktuBalas,
                    ]);
                    $this->notif($user[$u], 'balasan', "{$nama[$milik[$n]]} membalas komentar Anda pada ide: {$ide[$n][1]}", $idIde[$n], $waktuBalas);
                }
            }
        }

        // Follow
        foreach (array_keys($user) as $u) {
            $lain = array_values(array_diff(array_keys($user), [$u]));
            shuffle($lain);
            foreach (array_slice($lain, 0, mt_rand(3, 5)) as $f) {
                $waktu = $sekarang->copy()->subDays(mt_rand(1, 30));
                DB::table('follows')->insert(['id_follower' => $user[$u], 'id_following' => $user[$f], 'created_at' => $waktu]);
                $this->notif($user[$f], 'follow', "{$nama[$u]} mulai mengikuti Anda.", $user[$u], $waktu);
            }
        }

        // Kolaborasi: [indeks ide, indeks pengaju, pesan, status]
        $kolab = [
            [0, 7, 'Saya bisa membantu bagian rangkaian dan pemasangan sensor.', 'accepted'],
            [2, 6, 'Usaha saya bisa menjadi tempat penukaran saldo bank sampah.', 'pending'],
            [4, 1, 'Sebagai guru, saya bisa menyiapkan modul untuk pemula.', 'accepted'],
            [8, 2, 'Saya bisa membantu membuat sketsa dan tipografi mural.', 'pending'],
            [10, 3, 'Komunitas kami punya relasi dengan beberapa kelompok tani.', 'rejected'],
        ];
        foreach ($kolab as [$n, $u, $pesan, $status]) {
            $waktu = $this->acak($dibuat[$n]);
            DB::table('collaborations')->insert([
                'id_ide' => $idIde[$n], 'id_user' => $user[$u], 'pesan' => $pesan, 'status' => $status, 'created_at' => $waktu,
            ]);
            $this->notif($user[$milik[$n]], 'kolaborasi_baru', "{$nama[$u]} mengajukan kolaborasi pada ide: {$ide[$n][1]}", $idIde[$n], $waktu);
        }

        // Laporan dan notifikasi moderasi untuk admin
        $waktu = $this->acak($dibuat[11]);
        DB::table('reports')->insert(['id_user' => $user[4], 'id_ide' => $idIde[11], 'alasan' => 'Deskripsinya terasa seperti iklan produk tertentu.', 'status' => 'pending', 'created_at' => $waktu]);
        $this->notif($admin, 'laporan_baru', "Laporan baru pada ide: {$ide[11][1]}", DB::table('reports')->max('id_laporan'), $waktu);

        DB::table('reports')->insert(['id_user' => $user[2], 'id_ide' => $idIde[16], 'alasan' => 'Ajakan investasi yang terlihat menyesatkan.', 'status' => 'resolved', 'created_at' => $dibuat[16]]);
        $this->notif($user[6], 'ide_ditolak', "Ide \"{$ide[16][1]}\" ditolak. Alasan: Mengandung ajakan investasi yang menyesatkan.", $idIde[16], $dibuat[16]);

        foreach ([14, 15] as $n) {
            $this->notif($admin, 'moderasi_ide', "Ide baru menunggu moderasi: {$ide[$n][1]}", $idIde[$n], $dibuat[$n]);
        }

        $this->command?->info('Data demo dibuat. Masuk sebagai rina@demo.test / password123 (semua akun demo memakai sandi yang sama).');
    }

    private function acak(Carbon $dari): Carbon
    {
        $sampai = now()->timestamp;
        $awal = min($dari->timestamp + 600, $sampai - 60);

        return Carbon::createFromTimestamp(mt_rand($awal, $sampai));
    }

    private function notif(int $idUser, string $tipe, string $pesan, int $referensi, Carbon $waktu): void
    {
        DB::table('notifications')->insert([
            'id_user' => $idUser, 'tipe' => $tipe, 'pesan' => $pesan, 'id_referensi' => $referensi,
            'is_read' => mt_rand(0, 100) < 70, 'created_at' => $this->acak($waktu),
        ]);
    }

    // Gambar sampul SVG berlatar gradasi, tanpa unduhan dari internet
    private function simpanSampul(string $slug, string $judul, string $kategori, array $warna): string
    {
        $baris = array_slice(explode("\n", wordwrap($judul, 26, "\n", true)), 0, 3);
        $teks = '';
        foreach ($baris as $i => $b) {
            $teks .= '<tspan x="70" y="'.(300 + $i * 78).'">'.htmlspecialchars($b, ENT_XML1).'</tspan>';
        }

        $svg = <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 630">
<defs><linearGradient id="g" x1="0" y1="0" x2="1" y2="1"><stop offset="0" stop-color="{$warna[1]}"/><stop offset="1" stop-color="{$warna[2]}"/></linearGradient></defs>
<rect width="1200" height="630" fill="url(#g)"/>
<circle cx="1020" cy="120" r="230" fill="#fff" opacity=".12"/>
<circle cx="900" cy="560" r="170" fill="#fff" opacity=".10"/>
<text x="70" y="150" font-family="Arial, sans-serif" font-size="30" font-weight="700" fill="#fff" opacity=".85" letter-spacing="4">{$this->huruf($kategori)}</text>
<text font-family="Arial, sans-serif" font-size="62" font-weight="800" fill="#fff">{$teks}</text>
</svg>
SVG;

        Storage::disk('public')->put("ide/demo-{$slug}.svg", $svg);

        return "ide/demo-{$slug}.svg";
    }

    private function huruf(string $teks): string
    {
        return htmlspecialchars(mb_strtoupper($teks), ENT_XML1);
    }
}
