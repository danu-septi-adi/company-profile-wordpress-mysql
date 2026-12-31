<?php
/**
 * Expands all 9 real open-source project articles into full, well-structured,
 * humanized Indonesian technical articles (problem, how it works, key details,
 * audience, links) + enriches WordPress attachment metadata for fresh WebP thumbs.
 */

$articles = [
    'd-slim-kompres-offline-android' => <<<HTML
<p>Kebanyakan aplikasi kompres file meminta kita mengunggah foto, video, atau dokumen kantor ke server mereka dulu. Cara itu makan kuota, terasa lambat saat koneksi jelek, dan bikin file pribadi mampir ke komputer orang lain. <strong>D-Slim</strong> dibuat supaya semua proses kompresi berjalan di HP sendiri.</p>
<h2>Apa saja yang bisa diperkecil</h2>
<p>D-Slim mendukung foto, video, audio, PDF, dokumen Office, dan arsip ZIP dalam satu aplikasi Android. Pada pengujian nyata dengan kumpulan file campuran sebesar <strong>2,01 GB</strong>, hasil kompresinya turun menjadi <strong>450,93 MB</strong> — hemat ruang sekitar <strong>78,1%</strong>.</p>
<h2>Kenapa tetap offline</h2>
<ul>
  <li>Tidak perlu koneksi internet saat memproses file.</li>
  <li>Dokumen kerja dan foto keluarga tidak pernah keluar dari perangkat.</li>
  <li>Gratis digunakan tanpa iklan yang mengganggu layar.</li>
</ul>
<h2>Siapa yang cocok memakai</h2>
<p>Cocok buat pengguna Android dengan ruang penyimpanan terbatas, pelajar yang sering mengirim PDF tugas, atau siapa saja yang ingin merapikan galeri dan folder unduhan tanpa berlangganan aplikasi berbayar.</p>
<p style="margin-top:24px;"><a class="cg-btn-primary" style="display:inline-block;text-decoration:none;margin-right:12px;" href="https://d-slim.is-fast.my.id/" target="_blank" rel="noopener">Buka Website D-Slim</a> <a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/D-Slim" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>
HTML,

    'tvku-stream-tv-indonesia-ringan' => <<<HTML
<p>Banyak STB Android lawas hanya punya RAM 1 GB. Saat dipasangi aplikasi streaming modern yang penuh banner dan animasi, navigasinya tersendat atau langsung keluar sendiri. <strong>TVKu</strong> dibangun khusus untuk skenario yang jauh lebih sederhana: nyalakan perangkat, langsung tonton siaran TV Indonesia.</p>
<h2>Dirancang ringan dari awal</h2>
<p>Ukuran APK TVKu hanya <strong>1,41 MB</strong>. Saat dibuka, layar langsung masuk mode fullscreen tanpa layar sambutan berlapis-lapis. Pergantian siaran tetap memakai tombol <strong>CH+ / CH-</strong> supaya orang tua atau anggota keluarga di rumah langsung paham seperti memakai TV lama.</p>
<h2>Perilaku saat koneksi tidak stabil</h2>
<ul>
  <li>Resolusi video menyesuaikan otomatis mengikuti kecepatan jaringan.</li>
  <li>Tidak ada iklan popup yang memutus siaran.</li>
  <li>Tidak memaksa pengguna bolak-balik mengunduh pembaruan APK.</li>
</ul>
<h2>Perangkat yang didukung</h2>
<p>Berjalan nyaman di Android TV, STB RAM 1 GB, maupun HP Android biasa untuk menonton siaran harian tanpa beban memori berlebih.</p>
<p style="margin-top:24px;"><a class="cg-btn-primary" style="display:inline-block;text-decoration:none;" href="https://tvku.is-fast.my.id/" target="_blank" rel="noopener">Buka Website TVKu</a></p>
HTML,

    'ketuk2x-layar-android-36kb' => <<<HTML
<p>Di hampir semua HP Android, tombol fisik power dan volume adalah komponen yang paling cepat longgar atau rusak karena dipakai puluhan kali sehari. <strong>Ketuk2x</strong> mengurangi beban itu dengan gerakan ketuk cepat dua kali untuk menyalakan layar, mematikan layar, dan membuka kontrol volume.</p>
<h2>Ukuran mini, dampak terasa</h2>
<p>Ukuran APK-nya hanya <strong>36,4 KB</strong> — jauh lebih kecil daripada satu foto di galeri. Tidak membutuhkan akses root, bebas iklan, dan tidak berjalan dengan layanan latar belakang berat yang menguras baterai.</p>
<h2>Aman bersama aplikasi mobile banking</h2>
<p>Beberapa utilitas layar sering bentrok dengan proteksi layar milik aplikasi perbankan karena izin overlay yang berlebihan. Ketuk2x dirancang tetap ramah saat dipakai berdampingan dengan aplikasi mobile banking sehari-hari.</p>
<p style="margin-top:24px;"><a class="cg-btn-primary" style="display:inline-block;text-decoration:none;margin-right:12px;" href="https://ketuk2x.is-fast.my.id/" target="_blank" rel="noopener">Buka Website Ketuk2x</a> <a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/ketuk2x-web" target="_blank" rel="noopener">Lihat Repo Web di GitHub →</a></p>
HTML,

    'mynotes-keuangan-pribadi-offline' => <<<HTML
<p>Mencatat pengeluaran harian jadi malas kalau aplikasi harus menunggu loading server setiap kali dibuka. <strong>MyNotes</strong> menyimpan seluruh datanya secara lokal menggunakan <strong>SQLite</strong> di atas <strong>React Native (Expo)</strong> sehingga tetap cepat dan bisa dipakai penuh tanpa internet.</p>
<h2>Fitur utama di dalam satu aplikasi</h2>
<ul>
  <li>Pelacak keuangan pribadi dengan dukungan banyak mata uang.</li>
  <li>Kalkulator konversi kurs kustom untuk hitung cepat kebutuhan belanja atau transaksi luar negeri.</li>
  <li>FX Radar untuk memantau pergerakan harga <strong>XAUUSD</strong>.</li>
  <li>Catatan produktivitas harian agar jadwal dan pengingat tidak terpencar di banyak aplikasi.</li>
</ul>
<h2>Arah pengembangan</h2>
<p>Fokus utamanya tetap menjaga privasi data pengguna di perangkat sendiri dengan struktur kode yang mudah dipelajari dan dikembangkan di GitHub.</p>
<p style="margin-top:24px;"><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/mynotes" target="_blank" rel="noopener">Lihat Kode Sumber MyNotes di GitHub →</a></p>
HTML,

    'automation-builder-pipeline-visual' => <<<HTML
<p>Ketika alur otomatisasi mulai terdiri dari banyak langkah dan percabangan, membaca file konfigurasi teks panjang jadi rawan salah. <strong>Automation Builder</strong> dibuat sebagai antarmuka web visual untuk menyusun dan meninjau pipeline tugas modular langsung di browser.</p>
<h2>Kenapa tampilan visual membantu</h2>
<p>Dengan melihat hubungan antar langkah secara visual, kita lebih cepat menemukan alur yang berulang atau urutan tugas yang keliru sebelum dijalankan pada sistem produksi.</p>
<h2>Bisa dipakai untuk eksperimen</h2>
<p>Kode sumbernya terbuka di GitHub sehingga bisa langsung di-clone dan disesuaikan untuk prototipe otomatisasi, integrasi webhook, atau orkestrasi tugas harian.</p>
<p style="margin-top:24px;"><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/automation-builder" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>
HTML,

    'classic-project-web-emulasi-retro' => <<<HTML
<p>Proyek-proyek emulasi retro sering tersebar di banyak thread forum dan repositori berbeda sehingga sulit dicari kembali. <strong>Classic Project Web</strong> merangkum semuanya dalam satu katalog web yang bersih dan mudah dijelajahi.</p>
<h2>Fokus pada kemudahan mencari</h2>
<p>Setiap entri dirapikan dengan informasi ringkas agar pengunjung bisa langsung memahami tujuan inisiatifnya tanpa harus berpindah-pindah halaman.</p>
<p style="margin-top:24px;"><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/classic-project-web" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>
HTML,

    'wedding-invitation-json-web' => <<<HTML
<p>Saat membantu membuat undangan pernikahan digital, perubahan paling sering justru datang di menit akhir: ejaan nama orang tua, jam akad, atau alamat gedung. Di proyek <strong>Wedding Invitation</strong>, seluruh data konten dipisahkan ke dalam satu file <strong>JSON</strong>.</p>
<h2>Keuntungan pemisahan konten ke JSON</h2>
<ul>
  <li>Mengganti nama mempelai, jadwal, dan lokasi cukup di satu tempat tanpa menyentuh struktur HTML.</li>
  <li>Tampilan responsif untuk layar HP tamu undangan.</li>
  <li>Sudah menyertakan pemutar audio latar yang ringan.</li>
</ul>
<p style="margin-top:24px;"><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/wedding-invitation" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>
HTML,

    'android-kotlin-starter-template' => <<<HTML
<p>Setiap kali memulai proyek Android baru, pekerjaan awal yang paling membosankan adalah merapikan konfigurasi Gradle dan struktur folder dasar. <strong>Android Kotlin Starter</strong> menyediakan titik awal yang bersih menggunakan <strong>Kotlin</strong> dan <strong>Gradle Kotlin DSL</strong>.</p>
<h2>Manfaat untuk pengembangan cepat</h2>
<p>Dengan struktur standar yang siap pakai, waktu bisa langsung diarahkan untuk menulis fitur aplikasi dan menguji logika inti alih-alih mengulang boilerplate konfigurasi.</p>
<p style="margin-top:24px;"><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/android-kotlin-starter" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>
HTML,

    'laravel-crud-learning-referensi' => <<<HTML
<p>Saat baru belajar atau sedang ingin mengecek pola dasar dengan cepat, proyek contoh yang terlalu besar justru bikin bingung. <strong>Laravel CRUD Learning</strong> sengaja dibuat ringkas menggunakan <strong>Laravel 10</strong> dan <strong>Blade templating</strong>.</p>
<h2>Isi yang dipelajari</h2>
<ul>
  <li>Alur Create, Read, Update, dan Delete (CRUD) yang rapi mengikuti konvensi Laravel.</li>
  <li>Pemisahan layout dan view menggunakan Blade templating.</li>
  <li>Struktur folder standar untuk referensi cepat pembuatan modul administrasi.</li>
</ul>
<p style="margin-top:24px;"><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/laravel-crud-learning" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>
HTML,
];

foreach ($articles as $slug => $html) {
    $p = get_posts(['post_type' => 'post', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1]);
    if (empty($p)) continue;
    wp_update_post(['ID' => $p[0]->ID, 'post_content' => $html]);
    echo "[EXPANDED] $slug (ID {$p[0]->ID})\n";
}

// Force WP to regenerate responsive thumbnail sizes from the newly overwritten WebP files
require_once ABSPATH . 'wp-admin/includes/image.php';
$thumbs = get_posts(['post_type' => 'attachment', 'posts_per_page' => -1, 'post_status' => 'inherit']);
foreach ($thumbs as $t) {
    $file = get_attached_file($t->ID);
    if ($file && str_contains($file, '/posts/') && str_ends_with($file, '.webp') && file_exists($file)) {
        $meta = wp_generate_attachment_metadata($t->ID, $file);
        wp_update_attachment_metadata($t->ID, $meta);
        echo "[REBUILT THUMB] {$t->post_title}\n";
    }
}
echo "[DONE]\n";
