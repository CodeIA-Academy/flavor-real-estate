<?php
/**
 * Lógica de activación del plugin.
 *
 * @package Flavor\RealEstate
 */

namespace Flavor\RealEstate;

defined('ABSPATH') || exit;

class Activator
{
    public static function activate(): void
    {
        // Registrar CPTs y taxonomías temporalmente para flush
        (new PostTypes\PropertyPostType())->register();
        (new PostTypes\AgentPostType())->register();
        (new Taxonomies\PropertyTaxonomies())->register();
        (new Taxonomies\AgentTaxonomies())->register();

        // Insertar términos predefinidos
        self::insertDefaultTerms();

        // Flush rewrite rules
        flush_rewrite_rules();

        // Guardar versión
        update_option('flavor_re_version', FLAVOR_RE_VERSION);

        // Guardar defaults de configuración si no existen
        self::setDefaultOptions();
    }

    private static function insertDefaultTerms(): void
    {
        // Tipo de Propiedad (jerárquica)
        $property_types = [
            'Apartamento', 'Casa', 'Chalet', 'Dúplex', 'Ático',
            'Estudio', 'Local Comercial', 'Oficina', 'Terreno',
            'Nave Industrial', 'Garaje', 'Trastero',
        ];
        foreach ($property_types as $term) {
            if (!term_exists($term, 'property_type')) {
                wp_insert_term($term, 'property_type');
            }
        }

        // Tipo de Operación
        $operation_types = ['Venta', 'Alquiler', 'Alquiler Vacacional', 'Traspaso'];
        foreach ($operation_types as $term) {
            if (!term_exists($term, 'operation_type')) {
                wp_insert_term($term, 'operation_type');
            }
        }

        // Ubicaciones (jerárquica)
        self::insertLocationTerms();

        // Características
        $features = [
            'Piscina', 'Garaje', 'Ascensor', 'Terraza', 'Balcón', 'Jardín',
            'Trastero', 'Aire Acondicionado', 'Calefacción', 'Cocina Equipada',
            'Armarios Empotrados', 'Portero', 'Seguridad 24h', 'Gimnasio',
            'Zona Comunitaria', 'Parking', 'Amueblado', 'Mascotas Permitidas',
        ];
        foreach ($features as $term) {
            if (!term_exists($term, 'property_feature')) {
                wp_insert_term($term, 'property_feature');
            }
        }

        // Estado de construcción
        $statuses = [
            'Obra Nueva', 'Segunda Mano', 'En Construcción',
            'Para Reformar', 'Reformado', 'Buen Estado',
        ];
        foreach ($statuses as $term) {
            if (!term_exists($term, 'property_status')) {
                wp_insert_term($term, 'property_status');
            }
        }

        // Certificado Energético
        $energy = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'En trámite', 'Exento'];
        foreach ($energy as $term) {
            if (!term_exists($term, 'energy_certificate')) {
                wp_insert_term($term, 'energy_certificate');
            }
        }

        // Especialización de agentes
        $specializations = [
            'Residencial', 'Comercial', 'Industrial',
            'Lujo', 'Inversiones', 'Alquiler',
        ];
        foreach ($specializations as $term) {
            if (!term_exists($term, 'agent_specialization')) {
                wp_insert_term($term, 'agent_specialization');
            }
        }
    }

    private static function insertLocationTerms(): void
    {
        $locations = [
            'Madrid' => [
                'Centro' => ['Sol', 'Malasaña', 'Chueca', 'La Latina'],
                'Chamberí' => ['Trafalgar', 'Ríos Rosas'],
                'Salamanca' => ['Recoletos', 'Goya'],
            ],
            'Barcelona' => [
                'Eixample' => ['Dreta de l\'Eixample', 'Esquerra de l\'Eixample'],
                'Gràcia' => ['Vila de Gràcia'],
                'Ciutat Vella' => ['El Born', 'Barrio Gótico'],
            ],
            'Valencia' => [
                'Ciutat Vella' => ['El Carmen'],
                'Ruzafa' => [],
            ],
            'Sevilla' => [
                'Centro' => ['Santa Cruz'],
            ],
            'Málaga' => [
                'Centro Histórico' => [],
            ],
        ];

        foreach ($locations as $city => $districts) {
            $city_term = term_exists($city, 'property_location');
            if (!$city_term) {
                $city_term = wp_insert_term($city, 'property_location');
            }
            if (is_wp_error($city_term)) {
                continue;
            }
            $city_id = is_array($city_term) ? $city_term['term_id'] : $city_term;

            foreach ($districts as $district => $zones) {
                $district_term = term_exists($district, 'property_location', (int) $city_id);
                if (!$district_term) {
                    $district_term = wp_insert_term($district, 'property_location', [
                        'parent' => (int) $city_id,
                    ]);
                }
                if (is_wp_error($district_term)) {
                    continue;
                }
                $district_id = is_array($district_term) ? $district_term['term_id'] : $district_term;

                foreach ($zones as $zone) {
                    if (!term_exists($zone, 'property_location', (int) $district_id)) {
                        wp_insert_term($zone, 'property_location', [
                            'parent' => (int) $district_id,
                        ]);
                    }
                }
            }
        }
    }

    private static function setDefaultOptions(): void
    {
        $defaults = [
            'flavor_re_default_currency'   => 'EUR',
            'flavor_re_measurement_unit'    => 'm2',
            'flavor_re_properties_per_page' => 12,
            'flavor_re_reference_prefix'    => 'FR-',
        ];

        foreach ($defaults as $key => $value) {
            if (get_option($key) === false) {
                update_option($key, $value);
            }
        }
    }
}
