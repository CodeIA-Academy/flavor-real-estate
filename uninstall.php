<?php
/**
 * Limpieza al desinstalar el plugin Flavor Real Estate.
 *
 * @package Flavor\RealEstate
 */

defined('WP_UNINSTALL_PLUGIN') || exit;

// Eliminar propiedades
$properties = get_posts([
    'post_type'      => 'property',
    'posts_per_page' => -1,
    'post_status'    => 'any',
    'fields'         => 'ids',
]);
foreach ($properties as $id) {
    wp_delete_post($id, true);
}

// Eliminar agentes
$agents = get_posts([
    'post_type'      => 'flavor_agent',
    'posts_per_page' => -1,
    'post_status'    => 'any',
    'fields'         => 'ids',
]);
foreach ($agents as $id) {
    wp_delete_post($id, true);
}

// Eliminar términos de taxonomías
$taxonomies = [
    'property_type', 'operation_type', 'property_location',
    'property_feature', 'property_status', 'energy_certificate',
    'agent_specialization',
];
foreach ($taxonomies as $taxonomy) {
    $terms = get_terms([
        'taxonomy'   => $taxonomy,
        'hide_empty' => false,
        'fields'     => 'ids',
    ]);
    if (!is_wp_error($terms)) {
        foreach ($terms as $term_id) {
            wp_delete_term($term_id, $taxonomy);
        }
    }
}

// Eliminar opciones del plugin
global $wpdb;
$wpdb->query("DELETE FROM {$wpdb->options} WHERE option_name LIKE 'flavor_re_%'");

// Limpiar rewrite rules
flush_rewrite_rules();
