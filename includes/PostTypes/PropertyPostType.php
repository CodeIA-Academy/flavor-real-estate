<?php
/**
 * Custom Post Type: Property (Propiedades).
 *
 * @package Flavor\RealEstate\PostTypes
 */

namespace Flavor\RealEstate\PostTypes;

defined('ABSPATH') || exit;

class PropertyPostType
{
    public function register(): void
    {
        register_post_type('property', [
            'labels'             => $this->getLabels(),
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => ['slug' => 'propiedades', 'with_front' => false],
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 5,
            'menu_icon'          => 'dashicons-building',
            'supports'           => ['title', 'editor', 'thumbnail', 'custom-fields', 'excerpt'],
            'show_in_rest'       => true,
        ]);
    }

    private function getLabels(): array
    {
        return [
            'name'                  => __('Propiedades', 'flavor-real-estate'),
            'singular_name'         => __('Propiedad', 'flavor-real-estate'),
            'menu_name'             => __('Propiedades', 'flavor-real-estate'),
            'name_admin_bar'        => __('Propiedad', 'flavor-real-estate'),
            'add_new'               => __('Añadir nueva', 'flavor-real-estate'),
            'add_new_item'          => __('Añadir nueva propiedad', 'flavor-real-estate'),
            'new_item'              => __('Nueva propiedad', 'flavor-real-estate'),
            'edit_item'             => __('Editar propiedad', 'flavor-real-estate'),
            'view_item'             => __('Ver propiedad', 'flavor-real-estate'),
            'all_items'             => __('Todas las propiedades', 'flavor-real-estate'),
            'search_items'          => __('Buscar propiedades', 'flavor-real-estate'),
            'parent_item_colon'     => __('Propiedad padre:', 'flavor-real-estate'),
            'not_found'             => __('No se encontraron propiedades.', 'flavor-real-estate'),
            'not_found_in_trash'    => __('No hay propiedades en la papelera.', 'flavor-real-estate'),
            'featured_image'        => __('Imagen principal', 'flavor-real-estate'),
            'set_featured_image'    => __('Establecer imagen principal', 'flavor-real-estate'),
            'remove_featured_image' => __('Eliminar imagen principal', 'flavor-real-estate'),
            'use_featured_image'    => __('Usar como imagen principal', 'flavor-real-estate'),
            'archives'              => __('Archivo de propiedades', 'flavor-real-estate'),
            'filter_items_list'     => __('Filtrar propiedades', 'flavor-real-estate'),
        ];
    }
}
