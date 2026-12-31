<?php
require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

$full = WP_CONTENT_DIR . '/uploads/compastian/hero-hq-sunset.webp';
$existing = get_posts(['post_type'=>'attachment','title'=>'Compastian HQ Sunset WebP','post_status'=>'inherit','posts_per_page'=>1]);
if (!empty($existing)) {
    $att_id = $existing[0]->ID;
} else {
    $ft = wp_check_filetype(basename($full), null);
    $att_id = wp_insert_attachment(['post_mime_type'=>$ft['type'] ?: 'image/webp','post_title'=>'Compastian HQ Sunset WebP','post_status'=>'inherit'], $full);
    $meta = wp_generate_attachment_metadata($att_id, $full);
    wp_update_attachment_metadata($att_id, $meta);
}
$url = wp_get_attachment_url($att_id);
$home = get_page_by_path('home');
$data = json_decode(get_post_meta($home->ID, '_elementor_data', true), true);
$data[0]['settings']['background_image'] = ['id'=>$att_id, 'url'=>$url];
$data[0]['settings']['background_overlay_color'] = 'rgba(11,15,23,0.86)';
$data[0]['settings']['background_overlay_color_b'] = 'rgba(255,106,26,0.12)';
update_post_meta($home->ID, '_elementor_data', wp_slash(wp_json_encode($data)));
delete_post_meta($home->ID, '_elementor_css');
if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
echo "[OK] Home Hero updated to hero-hq-sunset.webp (att $att_id -> $url)\n";
