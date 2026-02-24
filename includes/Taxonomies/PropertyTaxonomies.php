<?php
/**
 * Taxonomías del CPT Property.
 *
 * @package Flavor\RealEstate\Taxonomies
 */

namespace Flavor\RealEstate\Taxonomies;

defined('ABSPATH') || exit;

class PropertyTaxonomies
{
    public function register(): void
    {
        $this->registerPropertyType();
        $this->registerOperationType();
        $this->registerLocation();
        $this->registerFeature();
        $this->registerPropertyStatus();
        $this->registerEnergyCertificate();
    }

    private function registerPropertyType(): void
    {
        register_taxonomy('property_type', 'property', [
            'labels'            => [
                'name'              => __('Tipos de Propiedad', 'flavor-real-estate'),
                'singular_name'     => __('Tipo de Propiedad', 'flavor-real-estate'),
                'search_items'      => __('Buscar tipos', 'flavor-real-estate'),
                'all_items'         => __('Todos los tipos', 'flavor-real-estate'),
                'parent_item'       => __('Tipo padre', 'flavor-real-estate'),
                'parent_item_colon' => __('Tipo padre:', 'flavor-real-estate'),
                'edit_item'         => __('Editar tipo', 'flavor-real-estate'),
                'update_item'       => __('Actualizar tipo', 'flavor-real-estate'),
                'add_new_item'      => __('Añadir nuevo tipo', 'flavor-real-estate'),
                'new_item_name'     => __('Nuevo nombre de tipo', 'flavor-real-estate'),
                'menu_name'         => __('Tipo de Propiedad', 'flavor-real-estate'),
            ],
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'tipo-propiedad'],
        ]);
    }

    private function registerOperationType(): void
    {
        register_taxonomy('operation_type', 'property', [
            'labels'            => [
                'name'          => __('Tipos de Operación', 'flavor-real-estate'),
                'singular_name' => __('Tipo de Operación', 'flavor-real-estate'),
                'search_items'  => __('Buscar operaciones', 'flavor-real-estate'),
                'all_items'     => __('Todas las operaciones', 'flavor-real-estate'),
                'edit_item'     => __('Editar operación', 'flavor-real-estate'),
                'update_item'   => __('Actualizar operación', 'flavor-real-estate'),
                'add_new_item'  => __('Añadir nueva operación', 'flavor-real-estate'),
                'new_item_name' => __('Nuevo nombre de operación', 'flavor-real-estate'),
                'menu_name'     => __('Tipo de Operación', 'flavor-real-estate'),
            ],
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'operacion'],
        ]);
    }

    private function registerLocation(): void
    {
        register_taxonomy('property_location', 'property', [
            'labels'            => [
                'name'              => __('Ubicaciones', 'flavor-real-estate'),
                'singular_name'     => __('Ubicación', 'flavor-real-estate'),
                'search_items'      => __('Buscar ubicaciones', 'flavor-real-estate'),
                'all_items'         => __('Todas las ubicaciones', 'flavor-real-estate'),
                'parent_item'       => __('Ubicación padre', 'flavor-real-estate'),
                'parent_item_colon' => __('Ubicación padre:', 'flavor-real-estate'),
                'edit_item'         => __('Editar ubicación', 'flavor-real-estate'),
                'update_item'       => __('Actualizar ubicación', 'flavor-real-estate'),
                'add_new_item'      => __('Añadir nueva ubicación', 'flavor-real-estate'),
                'new_item_name'     => __('Nuevo nombre de ubicación', 'flavor-real-estate'),
                'menu_name'         => __('Ubicación', 'flavor-real-estate'),
            ],
            'hierarchical'      => true,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => true,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'ubicacion'],
        ]);
    }

    private function registerFeature(): void
    {
        register_taxonomy('property_feature', 'property', [
            'labels'            => [
                'name'                       => __('Características', 'flavor-real-estate'),
                'singular_name'              => __('Característica', 'flavor-real-estate'),
                'search_items'               => __('Buscar características', 'flavor-real-estate'),
                'popular_items'              => __('Características populares', 'flavor-real-estate'),
                'all_items'                  => __('Todas las características', 'flavor-real-estate'),
                'edit_item'                  => __('Editar característica', 'flavor-real-estate'),
                'update_item'                => __('Actualizar característica', 'flavor-real-estate'),
                'add_new_item'               => __('Añadir nueva característica', 'flavor-real-estate'),
                'new_item_name'              => __('Nuevo nombre de característica', 'flavor-real-estate'),
                'separate_items_with_commas' => __('Separar con comas', 'flavor-real-estate'),
                'add_or_remove_items'        => __('Añadir o eliminar características', 'flavor-real-estate'),
                'choose_from_most_used'      => __('Elegir de las más usadas', 'flavor-real-estate'),
                'not_found'                  => __('No se encontraron características', 'flavor-real-estate'),
                'menu_name'                  => __('Características', 'flavor-real-estate'),
            ],
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => false,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'caracteristica'],
        ]);
    }

    private function registerPropertyStatus(): void
    {
        register_taxonomy('property_status', 'property', [
            'labels'            => [
                'name'          => __('Estado de Construcción', 'flavor-real-estate'),
                'singular_name' => __('Estado', 'flavor-real-estate'),
                'search_items'  => __('Buscar estados', 'flavor-real-estate'),
                'all_items'     => __('Todos los estados', 'flavor-real-estate'),
                'edit_item'     => __('Editar estado', 'flavor-real-estate'),
                'update_item'   => __('Actualizar estado', 'flavor-real-estate'),
                'add_new_item'  => __('Añadir nuevo estado', 'flavor-real-estate'),
                'new_item_name' => __('Nuevo nombre de estado', 'flavor-real-estate'),
                'menu_name'     => __('Estado', 'flavor-real-estate'),
            ],
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => false,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'estado-propiedad'],
        ]);
    }

    private function registerEnergyCertificate(): void
    {
        register_taxonomy('energy_certificate', 'property', [
            'labels'            => [
                'name'          => __('Certificado Energético', 'flavor-real-estate'),
                'singular_name' => __('Certificado', 'flavor-real-estate'),
                'search_items'  => __('Buscar certificados', 'flavor-real-estate'),
                'all_items'     => __('Todos los certificados', 'flavor-real-estate'),
                'edit_item'     => __('Editar certificado', 'flavor-real-estate'),
                'update_item'   => __('Actualizar certificado', 'flavor-real-estate'),
                'add_new_item'  => __('Añadir nuevo certificado', 'flavor-real-estate'),
                'new_item_name' => __('Nuevo nombre de certificado', 'flavor-real-estate'),
                'menu_name'     => __('Cert. Energético', 'flavor-real-estate'),
            ],
            'hierarchical'      => false,
            'public'            => true,
            'show_ui'           => true,
            'show_admin_column' => false,
            'show_in_rest'      => true,
            'rewrite'           => ['slug' => 'certificado-energetico'],
        ]);
    }
}
