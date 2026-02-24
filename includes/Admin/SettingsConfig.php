<?php
/**
 * Pestaña de Ajustes: Configuración.
 *
 * @package Flavor\RealEstate\Admin
 */

namespace Flavor\RealEstate\Admin;

defined('ABSPATH') || exit;

class SettingsConfig
{
    private const OPTION_GROUP = 'flavor_re_config_group';
    private const PAGE_SLUG    = 'flavor_re_config';
    private const SECTION      = 'flavor_re_config_section';

    public function getOptionGroup(): string
    {
        return self::OPTION_GROUP;
    }

    public function getPageSlug(): string
    {
        return self::PAGE_SLUG;
    }

    public function register(): void
    {
        add_settings_section(
            self::SECTION,
            __('Configuración General', 'flavor-real-estate'),
            function () {
                echo '<p>' . esc_html__('Ajustes de moneda, unidades y servicios externos.', 'flavor-real-estate') . '</p>';
            },
            self::PAGE_SLUG
        );

        $fields = $this->getFields();

        foreach ($fields as $key => $config) {
            register_setting(self::OPTION_GROUP, $key, [
                'type'              => $config['setting_type'] ?? 'string',
                'sanitize_callback' => $config['sanitize'] ?? 'sanitize_text_field',
                'default'           => $config['default'] ?? '',
            ]);

            add_settings_field(
                $key,
                $config['label'],
                [$this, 'renderField'],
                self::PAGE_SLUG,
                self::SECTION,
                ['key' => $key, 'config' => $config]
            );
        }
    }

    public function renderField(array $args): void
    {
        $key = $args['key'];
        $config = $args['config'];
        $value = get_option($key, $config['default'] ?? '');
        $type = $config['type'] ?? 'text';

        if ($type === 'select') {
            printf('<select id="%s" name="%s">', esc_attr($key), esc_attr($key));
            foreach ($config['options'] as $opt_value => $opt_label) {
                printf(
                    '<option value="%s" %s>%s</option>',
                    esc_attr($opt_value),
                    selected($value, $opt_value, false),
                    esc_html($opt_label)
                );
            }
            echo '</select>';
        } else {
            printf(
                '<input type="%s" id="%s" name="%s" value="%s" class="regular-text" placeholder="%s">',
                esc_attr($type === 'number' ? 'number' : 'text'),
                esc_attr($key),
                esc_attr($key),
                esc_attr($value),
                esc_attr($config['placeholder'] ?? '')
            );
        }

        if (!empty($config['description'])) {
            printf('<p class="description">%s</p>', esc_html($config['description']));
        }
    }

    private function getFields(): array
    {
        return [
            'flavor_re_default_currency' => [
                'label'   => __('Moneda por defecto', 'flavor-real-estate'),
                'type'    => 'select',
                'default' => 'EUR',
                'options' => [
                    'EUR' => __('Euro (€)', 'flavor-real-estate'),
                    'USD' => __('Dólar ($)', 'flavor-real-estate'),
                    'GBP' => __('Libra (£)', 'flavor-real-estate'),
                ],
            ],
            'flavor_re_measurement_unit' => [
                'label'   => __('Unidad de medida', 'flavor-real-estate'),
                'type'    => 'select',
                'default' => 'm2',
                'options' => [
                    'm2'  => __('Metros cuadrados (m²)', 'flavor-real-estate'),
                    'ft2' => __('Pies cuadrados (ft²)', 'flavor-real-estate'),
                    'ha'  => __('Hectáreas (ha)', 'flavor-real-estate'),
                ],
            ],
            'flavor_re_properties_per_page' => [
                'label'        => __('Propiedades por página', 'flavor-real-estate'),
                'type'         => 'number',
                'default'      => 12,
                'setting_type' => 'integer',
                'sanitize'     => 'absint',
            ],
            'flavor_re_google_maps_key' => [
                'label'       => __('Google Maps API Key', 'flavor-real-estate'),
                'type'        => 'text',
                'default'     => '',
                'description' => __('Necesaria para mostrar mapas en las propiedades.', 'flavor-real-estate'),
            ],
            'flavor_re_reference_prefix' => [
                'label'       => __('Prefijo de referencia', 'flavor-real-estate'),
                'type'        => 'text',
                'default'     => 'FR-',
                'description' => __('Prefijo para las referencias de propiedades (ej: FR-001).', 'flavor-real-estate'),
            ],
            'flavor_re_unsplash_key' => [
                'label'       => __('Unsplash Access Key', 'flavor-real-estate'),
                'type'        => 'text',
                'default'     => '',
                'placeholder' => 'Tu Access Key de Unsplash',
                'description' => __('Necesaria para descargar imágenes al generar datos de prueba. Crea una app en unsplash.com/developers y copia el Access Key (no el Secret Key).', 'flavor-real-estate'),
            ],
        ];
    }
}
