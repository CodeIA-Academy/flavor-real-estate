<?php
/**
 * Taxonomías del CPT Agent.
 *
 * @package Flavor\RealEstate\Taxonomies
 */

namespace Flavor\RealEstate\Taxonomies;

defined('ABSPATH') || exit;

class AgentTaxonomies
{
    public function register(): void
    {
        register_taxonomy('agent_specialization', 'flavor_agent', [
            'labels'            => [
                'name'                       => __('Especializaciones', 'flavor-real-estate'),
                'singular_name'              => __('Especialización', 'flavor-real-estate'),
                'search_items'               => __('Buscar especializaciones', 'flavor-real-estate'),
                'popular_items'              => __('Especializaciones populares', 'flavor-real-estate'),
                'all_items'                  => __('Todas las especializaciones', 'flavor-real-estate'),
                'edit_item'                  => __('Editar especialización', 'flavor-real-estate'),
                'update_item'                => __('Actualizar especialización', 'flavor-real-estate'),
                'add_new_item'               => __('Añadir nueva especialización', 'flavor-real-estate'),
                'new_item_name'              => __('Nuevo nombre de especialización', 'flavor-real-estate'),
                'separate_items_with_commas' => __('Separar con comas', 'flavor-real-estate'),
                'add_or_remove_items'        => __('Añadir o eliminar especializaciones', 'flavor-real-estate'),
                'choose_from_most_used'      => __('Elegir de las más usadas', 'flavor-real-estate'),
                'not_found'                  => __('No se encontraron especializaciones', 'flavor-real-estate'),
                'menu_name'                  => __('Especialización', 'flavor-real-estate'),
            ],
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'especializacion'],
        ]);
    }
}
