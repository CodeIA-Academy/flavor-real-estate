<?php
/**
 * Custom Post Type: Agent (Agentes).
 *
 * @package Flavor\RealEstate\PostTypes
 */

namespace Flavor\RealEstate\PostTypes;

defined('ABSPATH') || exit;

class AgentPostType
{
    public function register(): void
    {
        register_post_type('flavor_agent', [
            'labels'             => $this->getLabels(),
            'public'             => true,
            'publicly_queryable' => true,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'query_var'          => true,
            'rewrite'            => ['slug' => 'agentes', 'with_front' => false],
            'capability_type'    => 'post',
            'has_archive'        => true,
            'hierarchical'       => false,
            'menu_position'      => 6,
            'menu_icon'          => 'dashicons-businessperson',
            'supports'           => ['title', 'editor', 'thumbnail'],
            'show_in_rest'       => true,
        ]);
    }

    private function getLabels(): array
    {
        return [
            'name'                  => __('Agentes', 'flavor-real-estate'),
            'singular_name'         => __('Agente', 'flavor-real-estate'),
            'menu_name'             => __('Agentes', 'flavor-real-estate'),
            'name_admin_bar'        => __('Agente', 'flavor-real-estate'),
            'add_new'               => __('Añadir nuevo', 'flavor-real-estate'),
            'add_new_item'          => __('Añadir nuevo agente', 'flavor-real-estate'),
            'new_item'              => __('Nuevo agente', 'flavor-real-estate'),
            'edit_item'             => __('Editar agente', 'flavor-real-estate'),
            'view_item'             => __('Ver agente', 'flavor-real-estate'),
            'all_items'             => __('Todos los agentes', 'flavor-real-estate'),
            'search_items'          => __('Buscar agentes', 'flavor-real-estate'),
            'not_found'             => __('No se encontraron agentes.', 'flavor-real-estate'),
            'not_found_in_trash'    => __('No hay agentes en la papelera.', 'flavor-real-estate'),
            'featured_image'        => __('Foto del agente', 'flavor-real-estate'),
            'set_featured_image'    => __('Establecer foto del agente', 'flavor-real-estate'),
            'remove_featured_image' => __('Eliminar foto del agente', 'flavor-real-estate'),
            'use_featured_image'    => __('Usar como foto del agente', 'flavor-real-estate'),
        ];
    }
}
