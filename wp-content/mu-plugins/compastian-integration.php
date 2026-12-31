<?php
/**
 * Plugin Name: Compastian Group Integration
 * Description: Custom MU-plugin for Compastian Group: registers corporate CPTs with REST API support, exposes health endpoint, and signs outbound webhooks (HMAC-SHA256) to Go Gin Integration API.
 * Version: 1.1.0
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 1. Register Corporate Custom Post Types (exposed to WP REST API & Elementor)
 */
add_action('init', function () {
    $cpts = [
        'cg_service' => [
            'labels' => ['name' => 'Services', 'singular_name' => 'Service'],
            'public' => true,
            'has_archive' => false,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-admin-tools',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
            'rewrite' => ['slug' => 'service-item'],
        ],
        'cg_product' => [
            'labels' => ['name' => 'Products', 'singular_name' => 'Product'],
            'public' => true,
            'has_archive' => false,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-products',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
            'rewrite' => ['slug' => 'product-item'],
        ],
        'cg_career' => [
            'labels' => ['name' => 'Careers', 'singular_name' => 'Career'],
            'public' => true,
            'has_archive' => false,
            'show_in_rest' => true,
            'menu_icon' => 'dashicons-id',
            'supports' => ['title', 'editor', 'thumbnail', 'excerpt', 'custom-fields'],
            'rewrite' => ['slug' => 'career-item'],
        ],
    ];

    foreach ($cpts as $slug => $args) {
        register_post_type($slug, $args);
    }
});

/**
 * 2. REST API Health Endpoint for Kong / Monitoring
 */
add_action('rest_api_init', function () {
    register_rest_route('compastian/v1', '/health', [
        'methods' => 'GET',
        'permission_callback' => '__return_true',
        'callback' => function () {
            return new WP_REST_Response([
                'status' => 'ok',
                'service' => 'corporate-wordpress',
                'cpts' => ['cg_service', 'cg_product', 'cg_career'],
                'timestamp' => gmdate('c'),
            ], 200);
        },
    ]);
});

/**
 * 3. HMAC-SHA256 Signed Outbound Event Helper (WordPress -> Go Gin Integration API)
 */
function compastian_send_signed_event(string $endpoint, array $payload): array
{
    $base_url = rtrim((string) getenv('COMPASTIAN_INTEGRATION_URL'), '/');
    $secret   = (string) getenv('WP_INTEGRATION_HMAC_SECRET');

    if ($base_url === '' || $secret === '') {
        return ['ok' => false, 'error' => 'Integration environment variables not configured'];
    }

    $body      = wp_json_encode($payload);
    $timestamp = (string) time();
    $signature = hash_hmac('sha256', $timestamp . '.' . $body, $secret);

    $response = wp_remote_post($base_url . $endpoint, [
        'timeout' => 5,
        'headers' => [
            'Content-Type'     => 'application/json',
            'X-CG-Timestamp'   => $timestamp,
            'X-CG-Signature'   => $signature,
            'X-Correlation-ID' => wp_generate_uuid4(),
        ],
        'body' => $body,
    ]);

    if (is_wp_error($response)) {
        return ['ok' => false, 'error' => $response->get_error_message()];
    }

    return [
        'ok'   => wp_remote_retrieve_response_code($response) < 300,
        'code' => wp_remote_retrieve_response_code($response),
        'body' => wp_remote_retrieve_body($response),
    ];
}
