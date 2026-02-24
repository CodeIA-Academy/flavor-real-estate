<?php
/**
 * Meta Box para el CPT Property.
 *
 * @package Flavor\RealEstate\MetaBoxes
 */

namespace Flavor\RealEstate\MetaBoxes;

use Flavor\RealEstate\Helpers\Helpers;

defined('ABSPATH') || exit;

class PropertyMetaBox
{
    private const NONCE_ACTION = 'flavor_re_property_meta';
    private const NONCE_FIELD  = '_flavor_re_property_nonce';

    public function register(): void
    {
        add_meta_box(
            'flavor_re_property_details',
            __('Detalles de la Propiedad', 'flavor-real-estate'),
            [$this, 'render'],
            'property',
            'normal',
            'high'
        );
    }

    public function render(\WP_Post $post): void
    {
        wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD);
        include FLAVOR_RE_PATH . 'admin/views/meta-box-property.php';
    }

    public function save(int $post_id, \WP_Post $post): void
    {
        if (!$this->canSave($post_id)) {
            return;
        }

        $fields = $this->getFields();

        foreach ($fields as $key => $config) {
            $value = $_POST[$key] ?? '';
            $sanitized = $this->sanitizeField($value, $config['type']);
            update_post_meta($post_id, $key, $sanitized);
        }
    }

    private function canSave(int $post_id): bool
    {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return false;
        }
        if (!isset($_POST[self::NONCE_FIELD])) {
            return false;
        }
        if (!wp_verify_nonce($_POST[self::NONCE_FIELD], self::NONCE_ACTION)) {
            return false;
        }
        if (!current_user_can('edit_post', $post_id)) {
            return false;
        }
        return true;
    }

    private function sanitizeField(mixed $value, string $type): mixed
    {
        return match ($type) {
            'number' => is_numeric($value) ? (float) $value : '',
            'url'    => esc_url_raw($value),
            'email'  => sanitize_email($value),
            'select' => sanitize_text_field($value),
            'gallery' => is_array($value) ? array_map('absint', $value) : [],
            'file'   => absint($value),
            default  => sanitize_text_field($value),
        };
    }

    /**
     * Devuelve la definición de todos los campos meta de Property.
     */
    public function getFields(): array
    {
        return [
            // Precio
            '_property_price' => [
                'label'   => __('Precio', 'flavor-real-estate'),
                'type'    => 'number',
                'group'   => 'price',
                'step'    => '0.01',
            ],
            '_property_price_before' => [
                'label'   => __('Precio anterior', 'flavor-real-estate'),
                'type'    => 'number',
                'group'   => 'price',
                'step'    => '0.01',
            ],
            '_property_price_label' => [
                'label'   => __('Etiqueta de precio', 'flavor-real-estate'),
                'type'    => 'text',
                'group'   => 'price',
                'placeholder' => __('Ej: Desde, Consultar', 'flavor-real-estate'),
            ],
            '_property_currency' => [
                'label'   => __('Moneda', 'flavor-real-estate'),
                'type'    => 'select',
                'group'   => 'price',
                'options' => Helpers::getCurrencies(),
            ],
            // Dimensiones
            '_property_built_area' => [
                'label'   => __('Superficie construida (m²)', 'flavor-real-estate'),
                'type'    => 'number',
                'group'   => 'dimensions',
            ],
            '_property_usable_area' => [
                'label'   => __('Superficie útil (m²)', 'flavor-real-estate'),
                'type'    => 'number',
                'group'   => 'dimensions',
            ],
            '_property_plot_area' => [
                'label'   => __('Superficie parcela (m²)', 'flavor-real-estate'),
                'type'    => 'number',
                'group'   => 'dimensions',
            ],
            '_property_rooms' => [
                'label'   => __('Habitaciones', 'flavor-real-estate'),
                'type'    => 'number',
                'group'   => 'dimensions',
            ],
            '_property_bathrooms' => [
                'label'   => __('Baños', 'flavor-real-estate'),
                'type'    => 'number',
                'group'   => 'dimensions',
            ],
            '_property_floors' => [
                'label'   => __('Plantas', 'flavor-real-estate'),
                'type'    => 'number',
                'group'   => 'dimensions',
            ],
            '_property_floor_number' => [
                'label'   => __('Número de piso', 'flavor-real-estate'),
                'type'    => 'text',
                'group'   => 'dimensions',
            ],
            '_property_year_built' => [
                'label'   => __('Año de construcción', 'flavor-real-estate'),
                'type'    => 'number',
                'group'   => 'dimensions',
            ],
            '_property_orientation' => [
                'label'   => __('Orientación', 'flavor-real-estate'),
                'type'    => 'select',
                'group'   => 'dimensions',
                'options' => Helpers::getOrientations(),
            ],
            // Ubicación
            '_property_address' => [
                'label'   => __('Dirección', 'flavor-real-estate'),
                'type'    => 'text',
                'group'   => 'location',
            ],
            '_property_postal_code' => [
                'label'   => __('Código postal', 'flavor-real-estate'),
                'type'    => 'text',
                'group'   => 'location',
            ],
            '_property_city' => [
                'label'   => __('Ciudad', 'flavor-real-estate'),
                'type'    => 'text',
                'group'   => 'location',
            ],
            '_property_latitude' => [
                'label'   => __('Latitud', 'flavor-real-estate'),
                'type'    => 'text',
                'group'   => 'location',
            ],
            '_property_longitude' => [
                'label'   => __('Longitud', 'flavor-real-estate'),
                'type'    => 'text',
                'group'   => 'location',
            ],
            // Referencias
            '_property_reference' => [
                'label'   => __('Referencia', 'flavor-real-estate'),
                'type'    => 'text',
                'group'   => 'reference',
            ],
            '_property_cadastral_ref' => [
                'label'   => __('Referencia catastral', 'flavor-real-estate'),
                'type'    => 'text',
                'group'   => 'reference',
            ],
            // Estado
            '_property_availability' => [
                'label'   => __('Disponibilidad', 'flavor-real-estate'),
                'type'    => 'select',
                'group'   => 'status',
                'options' => Helpers::getAvailabilityOptions(),
            ],
            // Multimedia
            '_property_gallery' => [
                'label'   => __('Galería de imágenes', 'flavor-real-estate'),
                'type'    => 'gallery',
                'group'   => 'media',
            ],
            '_property_floor_plan' => [
                'label'   => __('Plano', 'flavor-real-estate'),
                'type'    => 'file',
                'group'   => 'media',
            ],
            '_property_virtual_tour_url' => [
                'label'   => __('URL Tour Virtual', 'flavor-real-estate'),
                'type'    => 'url',
                'group'   => 'media',
            ],
            '_property_video_url' => [
                'label'   => __('URL Video', 'flavor-real-estate'),
                'type'    => 'url',
                'group'   => 'media',
            ],
            // Agente
            '_property_agent_id' => [
                'label'   => __('Agente asignado', 'flavor-real-estate'),
                'type'    => 'select',
                'group'   => 'agent',
                'options' => '__agents__',
            ],
        ];
    }
}
