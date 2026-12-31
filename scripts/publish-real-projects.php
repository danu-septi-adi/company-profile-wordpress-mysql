<?php
/**
 * Replaces placeholder news posts with 9 REAL public open-source projects
 * from github.com/danu-septi-adi and live sites, written in plain,
 * natural Indonesian following the humanizer guidelines.
 */

// Remove old placeholder posts
foreach (['launching-compastian-ecosystem', 'why-polyglot-databases', 'realtime-marketplace-search-commerce', 'ai-analytics-clickhouse-fastapi', 'hello-world'] as $old_slug) {
    $old = get_posts(['post_type' => 'post', 'name' => $old_slug, 'post_status' => 'any', 'posts_per_page' => 1]);
    if (!empty($old)) {
        wp_delete_post($old[0]->ID, true);
        echo "[REMOVED PLACEHOLDER] $old_slug\n";
    }
}

$get_webp = function (string $title): int {
    $p = get_posts(['post_type' => 'attachment', 'title' => $title, 'post_status' => 'inherit', 'posts_per_page' => 1]);
    return !empty($p) ? (int) $p[0]->ID : 0;
};

$t_hero   = $get_webp('Compastian HQ WebP');
$t_studio = $get_webp('Compastian Studio WebP');
$t_cloud  = $get_webp('Compastian Cloud Microservices WebP');
$t_market = $get_webp('Compastian Marketplace Commerce WebP');

$projects = [
    [
        'slug'    => 'd-slim-kompres-offline-android',
        'title'   => 'D-Slim: Kompres Foto, Video, dan Dokumen Langsung di HP Tanpa Server',
        'cat'     => 'Android',
        'thumb'   => $t_market,
        'excerpt' => 'Di pengujian langsung, file 2,01 GB turun jadi 450,93 MB (hemat 78,1%). Semua proses jalan di HP Android, gratis, dan bebas iklan.',
        'content' => '<p>Kebanyakan aplikasi kompres file meminta kita mengunggah foto dan dokumen pribadi ke server mereka dulu. D-Slim dibuat supaya semua proses itu berhenti di HP sendiri.</p>
<p>Aplikasi ini mengecilkan ukuran foto, video, audio, PDF, file Office, sampai arsip ZIP secara offline. Pada pengujian nyata, total file 2,01 GB berhasil diperkecil jadi 450,93 MB, alias hemat ruang sekitar 78,1%.</p>
<p>D-Slim bisa dipakai gratis dan tidak menampilkan iklan. Kode sumbernya terbuka di GitHub kalau kamu mau cek cara kerjanya atau ikut mengembangkan.</p>
<p><a class="cg-btn-primary" style="display:inline-block;text-decoration:none;margin-right:10px;" href="https://d-slim.is-fast.my.id/" target="_blank" rel="noopener">Buka Website D-Slim</a> <a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/D-Slim" target="_blank" rel="noopener">Lihat Repo GitHub →</a></p>',
    ],
    [
        'slug'    => 'tvku-stream-tv-indonesia-ringan',
        'title'   => 'TVKu: Aplikasi Streaming TV Indonesia 1,41 MB untuk Android TV dan STB',
        'cat'     => 'Android',
        'thumb'   => $t_cloud,
        'excerpt' => 'Dirancang khusus untuk STB RAM 1 GB dan Android TV. Langsung fullscreen, pindah channel pakai CH+/CH- seperti TV biasa, dan tanpa iklan.',
        'content' => '<p>Di STB lawas dengan RAM 1 GB, aplikasi streaming modern sering berat atau bahkan macet saat baru dibuka. TVKu hadir untuk kebutuhan yang jauh lebih sederhana: nyalakan, langsung tonton siaran TV Indonesia.</p>
<p>Ukuran APK-nya cuma 1,41 MB. Begitu dibuka langsung masuk mode fullscreen, dan perpindahan siaran tetap pakai tombol CH+/CH- supaya anggota keluarga di rumah tidak perlu belajar navigasi baru. Resolusi menyesuaikan otomatis sesuai koneksi, bebas iklan, dan tidak menuntut update APK terus-menerus.</p>
<p><a class="cg-btn-primary" style="display:inline-block;text-decoration:none;" href="https://tvku.is-fast.my.id/" target="_blank" rel="noopener">Buka Website TVKu</a></p>',
    ],
    [
        'slug'    => 'ketuk2x-layar-android-36kb',
        'title'   => 'Ketuk2x: Nyalakan dan Matikan Layar Tanpa Tombol Power (Hanya 36,4 KB)',
        'cat'     => 'Android',
        'thumb'   => $t_studio,
        'excerpt' => 'Ukurannya 36,4 KB, tidak butuh root, bebas iklan, dan aman dipakai bareng aplikasi mobile banking.',
        'content' => '<p>Tombol power dan volume di HP biasanya paling cepat aus. Ketuk2x membantu mengurangi pemakaian tombol fisik dengan gerakan ketuk cepat dua kali untuk menyalakan layar, mematikan layar, dan mengatur volume.</p>
<p>Ukurannya sangat kecil, hanya 36,4 KB. Tidak memerlukan akses root, tanpa iklan, dan dirancang aman dipakai bersamaan dengan aplikasi mobile banking.</p>
<p><a class="cg-btn-primary" style="display:inline-block;text-decoration:none;margin-right:10px;" href="https://ketuk2x.is-fast.my.id/" target="_blank" rel="noopener">Buka Website Ketuk2x</a> <a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/ketuk2x-web" target="_blank" rel="noopener">Lihat Repo Web →</a></p>',
    ],
    [
        'slug'    => 'mynotes-keuangan-pribadi-offline',
        'title'   => 'MyNotes: Catatan Keuangan Offline Multi-Mata Uang dengan React Native dan SQLite',
        'cat'     => 'Mobile & Finance',
        'thumb'   => $t_market,
        'excerpt' => 'Aplikasi offline-first pakai React Native (Expo) dan SQLite untuk catat pengeluaran, kalkulator kurs, dan FX Radar XAUUSD.',
        'content' => '<p>MyNotes menyimpan seluruh catatan keuangan langsung di perangkat lewat SQLite, jadi tetap bisa dipakai saat sinyal hilang. Aplikasi ini dibangun dengan React Native (Expo).</p>
<p>Di dalamnya ada pelacak multi-mata uang, kalkulator konversi kurs kustom, fitur FX Radar untuk memantau pergerakan XAUUSD, dan catatan produktivitas harian dalam satu tempat.</p>
<p><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/mynotes" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>',
    ],
    [
        'slug'    => 'automation-builder-pipeline-visual',
        'title'   => 'Automation Builder: Antarmuka Visual untuk Merancang Pipeline Tugas',
        'cat'     => 'Automation',
        'thumb'   => $t_cloud,
        'excerpt' => 'Antarmuka web untuk menyusun alur otomatisasi dan pipeline tugas modular secara visual.',
        'content' => '<p>Kalau alur kerja mulai bercabang, membaca konfigurasi panjang di file teks jadi cepat melelahkan. Automation Builder menyediakan antarmuka web visual supaya setiap langkah tugas bisa dirangkai dan dilihat hubungannya dengan jelas.</p>
<p>Repositorinya terbuka dan bisa dipakai sebagai fondasi eksperimen workflow modular di browser.</p>
<p><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/automation-builder" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>',
    ],
    [
        'slug'    => 'classic-project-web-emulasi-retro',
        'title'   => 'Classic Project Web: Katalog Inisiatif Emulasi Retro',
        'cat'     => 'Open Source',
        'thumb'   => $t_hero,
        'excerpt' => 'Halaman katalog dan showcase untuk proyek-proyek emulasi retro dalam satu tempat yang rapi.',
        'content' => '<p>Classic Project Web mengumpulkan daftar inisiatif emulasi retro ke dalam satu katalog web yang mudah ditelusuri. Tujuannya sederhana: memudahkan siapa saja melihat proyek yang sedang aktif tanpa harus mencari di banyak halaman terpisah.</p>
<p><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/classic-project-web" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>',
    ],
    [
        'slug'    => 'wedding-invitation-json-web',
        'title'   => 'Wedding Invitation: Undangan Digital Responsif Berbasis JSON',
        'cat'     => 'Web & UI',
        'thumb'   => $t_studio,
        'excerpt' => 'Template undangan pernikahan web yang ringan, responsif di HP, punya audio latar, dan datanya cukup diubah dari file JSON.',
        'content' => '<p>Saat membuat undangan pernikahan digital, bagian paling repot biasanya mengganti nama, jadwal, dan lokasi yang tersebar di banyak baris HTML. Di proyek ini semua isi disimpan di satu file JSON, lengkap dengan tampilan responsif dan pemutar musik latar.</p>
<p><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/wedding-invitation" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>',
    ],
    [
        'slug'    => 'android-kotlin-starter-template',
        'title'   => 'Android Kotlin Starter: Fondasi Bersih untuk Proyek Android Baru',
        'cat'     => 'Open Source',
        'thumb'   => $t_cloud,
        'excerpt' => 'Template awal proyek Android memakai Kotlin dan Gradle Kotlin DSL supaya pengembangan bisa langsung mulai tanpa setup berulang.',
        'content' => '<p>Setiap kali memulai aplikasi Android baru, kita sering mengulang konfigurasi Gradle dan struktur folder yang sama. Template ini sudah merapikan setup dasar Kotlin dan Gradle Kotlin DSL supaya bisa langsung di-clone dan dipakai.</p>
<p><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/android-kotlin-starter" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>',
    ],
    [
        'slug'    => 'laravel-crud-learning-referensi',
        'title'   => 'Laravel CRUD Learning: Referensi CRUD & Blade Templating',
        'cat'     => 'Open Source',
        'thumb'   => $t_hero,
        'excerpt' => 'Proyek referensi arsitektur CRUD dan Blade templating menggunakan Laravel 10.',
        'content' => '<p>Proyek ini merangkum pola CRUD standar dan Blade templating di Laravel 10 dalam contoh yang ringkas. Cocok buat bahan belajar atau referensi cepat saat membangun modul administrasi sederhana.</p>
<p><a style="color:#FF6A1A;font-weight:600;text-decoration:none;" href="https://github.com/danu-septi-adi/laravel-crud-learning" target="_blank" rel="noopener">Lihat Kode Sumber di GitHub →</a></p>',
    ],
];

foreach ($projects as $i => $proj) {
    $cat = get_term_by('name', $proj['cat'], 'category');
    $cat_id = $cat ? (int) $cat->term_id : (int) wp_insert_term($proj['cat'], 'category')['term_id'];
    $date = date('Y-m-d H:i:s', strtotime("-" . ($i * 2) . " days"));

    $existing = get_posts(['post_type' => 'post', 'name' => $proj['slug'], 'post_status' => 'any', 'posts_per_page' => 1]);
    $data = [
        'post_type'     => 'post',
        'post_name'     => $proj['slug'],
        'post_title'    => $proj['title'],
        'post_excerpt'  => $proj['excerpt'],
        'post_content'  => $proj['content'],
        'post_status'   => 'publish',
        'post_date'     => $date,
        'post_category' => [$cat_id],
    ];
    if (!empty($existing)) {
        $data['ID'] = $existing[0]->ID;
        $pid = (int) wp_update_post($data);
    } else {
        $pid = (int) wp_insert_post($data);
    }
    if ($proj['thumb']) {
        set_post_thumbnail($pid, $proj['thumb']);
    }
    update_post_meta($pid, 'rank_math_title', $proj['title'] . ' | Compastian Group');
    update_post_meta($pid, 'rank_math_description', $proj['excerpt']);
    echo "[REAL POST] {$proj['slug']} (ID $pid, cat={$proj['cat']})\n";
}

// Expand news grid count on /news/ (12) and Home (6)
foreach (['news' => 12, 'home' => 6] as $slug => $cnt) {
    $pg = get_page_by_path($slug);
    if (!$pg) continue;
    $raw = get_post_meta($pg->ID, '_elementor_data', true);
    $raw = preg_replace('/\[compastian_news_grid count=\\"(\d+)\\"\]/', '[compastian_news_grid count=\"' . $cnt . '\"]', $raw);
    $raw = preg_replace('/\[compastian_news_grid count="(\d+)"\]/', '[compastian_news_grid count="' . $cnt . '"]', $raw);
    update_post_meta($pg->ID, '_elementor_data', wp_slash($raw));
    delete_post_meta($pg->ID, '_elementor_css');
    echo "[GRID UPDATED] $slug -> count=$cnt\n";
}

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "[ALL 9 REAL OPEN-SOURCE POSTS PUBLISHED]\n";
