<?php
/**
 * Imports the 9 bespoke project WebP thumbnails into WordPress Media Library
 * and assigns each one as the Featured Image of its matching open-source post.
 */
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$map = [
    'd-slim-kompres-offline-android'     => ['file' => 'd-slim.webp',              'title' => 'D-Slim Project Thumbnail'],
    'tvku-stream-tv-indonesia-ringan'    => ['file' => 'tvku.webp',                'title' => 'TVKu Project Thumbnail'],
    'ketuk2x-layar-android-36kb'         => ['file' => 'ketuk2x.webp',             'title' => 'Ketuk2x Project Thumbnail'],
    'mynotes-keuangan-pribadi-offline'   => ['file' => 'mynotes.webp',             'title' => 'MyNotes Project Thumbnail'],
    'automation-builder-pipeline-visual' => ['file' => 'automation-builder.webp',  'title' => 'Automation Builder Thumbnail'],
    'classic-project-web-emulasi-retro'  => ['file' => 'classic-project-web.webp', 'title' => 'Classic Project Thumbnail'],
    'wedding-invitation-json-web'        => ['file' => 'wedding-invitation.webp',  'title' => 'Wedding Invitation Thumbnail'],
    'android-kotlin-starter-template'    => ['file' => 'android-kotlin.webp',      'title' => 'Android Kotlin Starter Thumbnail'],
    'laravel-crud-learning-referensi'    => ['file' => 'laravel-crud.webp',        'title' => 'Laravel CRUD Thumbnail'],
];

foreach ($map as $slug => $info) {
    $post = get_posts(['post_type' => 'post', 'name' => $slug, 'post_status' => 'any', 'posts_per_page' => 1]);
    if (empty($post)) { echo "[MISS POST] $slug\n"; continue; }
    $post_id = $post[0]->ID;

    $existing = get_posts(['post_type' => 'attachment', 'title' => $info['title'], 'post_status' => 'inherit', 'posts_per_page' => 1]);
    if (!empty($existing)) {
        $att_id = $existing[0]->ID;
    } else {
        $full = WP_CONTENT_DIR . '/uploads/compastian/posts/' . $info['file'];
        $ft = wp_check_filetype(basename($full), null);
        $att_id = wp_insert_attachment([
            'post_mime_type' => $ft['type'] ?: 'image/webp',
            'post_title'     => $info['title'],
            'post_status'    => 'inherit',
        ], $full);
        $meta = wp_generate_attachment_metadata($att_id, $full);
        wp_update_attachment_metadata($att_id, $meta);
    }
    set_post_thumbnail($post_id, $att_id);
    echo "[ATTACHED] $slug (ID $post_id) <- {$info['file']} (att $att_id)\n";
}
echo "[DONE]\n";
