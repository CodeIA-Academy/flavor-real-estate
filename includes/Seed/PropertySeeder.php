<?php
/**
 * Seeder de propiedades de prueba.
 *
 * @package Flavor\RealEstate\Seed
 */

namespace Flavor\RealEstate\Seed;

defined('ABSPATH') || exit;

class PropertySeeder
{
    /** @var int[] */
    private array $agent_ids;

    private int $counter = 0;

    private ImageDownloader $imageDownloader;

    public function __construct(array $agent_ids, int $counter = 0)
    {
        $this->agent_ids = $agent_ids;
        $this->counter = $counter;
        $this->imageDownloader = new ImageDownloader();
    }

    /**
     * Genera 50 propiedades de prueba.
     */
    public function seed(): int
    {
        $distribution = $this->getDistribution();
        $count = 0;

        foreach ($distribution as $entry) {
            for ($i = 0; $i < $entry['count']; $i++) {
                $operation = $entry['operations'][$i] ?? 'Venta';
                $created = $this->createProperty($entry['type'], $operation);
                if ($created) {
                    $count++;
                }
            }
        }

        return $count;
    }

    /**
     * Genera propiedades de un tipo concreto con operaciones dadas.
     *
     * @param string   $type       Tipo de propiedad
     * @param string[] $operations Operaciones para cada propiedad
     * @return array{created: int, counter: int, titles: string[]}
     */
    public function seedBatch(string $type, array $operations): array
    {
        $created = 0;
        $titles = [];

        foreach ($operations as $operation) {
            $title = $this->createPropertyWithTitle($type, $operation);
            if ($title !== null) {
                $created++;
                $titles[] = $title;
            }
        }

        return [
            'created' => $created,
            'counter' => $this->counter,
            'titles'  => $titles,
        ];
    }

    /**
     * Crea una propiedad y devuelve su título (o null si falla).
     */
    private function createPropertyWithTitle(string $type, string $operation): ?string
    {
        $this->counter++;
        $ref = sprintf('%s%03d', get_option('flavor_re_reference_prefix', 'FR-'), $this->counter);
        $location = $this->getRandomLocation();
        $data = $this->generatePropertyData($type, $operation, $location);

        $post_id = wp_insert_post([
            'post_type'    => 'property',
            'post_title'   => $data['title'],
            'post_content' => $data['content'],
            'post_excerpt' => $data['excerpt'],
            'post_status'  => 'publish',
        ]);

        if (is_wp_error($post_id)) {
            return null;
        }

        update_post_meta($post_id, '_flavor_re_seed', '1');

        wp_set_object_terms($post_id, $type, 'property_type');
        wp_set_object_terms($post_id, $operation, 'operation_type');
        wp_set_object_terms($post_id, $location['terms'], 'property_location');
        wp_set_object_terms($post_id, $data['features'], 'property_feature');
        wp_set_object_terms($post_id, $data['status'], 'property_status');
        wp_set_object_terms($post_id, $data['energy'], 'energy_certificate');

        $image_query = $this->getImageQuery($type);
        $image_count = rand(3, 5);
        $image_ids = $this->imageDownloader->downloadPropertyImages($image_query, $image_count, $post_id);

        $gallery_ids = [];
        if (!empty($image_ids)) {
            set_post_thumbnail($post_id, $image_ids[0]);
            $gallery_ids = array_slice($image_ids, 1);
        }

        $agent_id = $this->agent_ids[array_rand($this->agent_ids)] ?? 0;
        $availability = $this->getRandomAvailability();

        $meta = [
            '_property_price'            => $data['price'],
            '_property_price_before'     => $data['price_before'],
            '_property_price_label'      => '',
            '_property_currency'         => 'EUR',
            '_property_built_area'       => $data['built_area'],
            '_property_usable_area'      => (int) ($data['built_area'] * 0.85),
            '_property_plot_area'        => $data['plot_area'],
            '_property_rooms'            => $data['rooms'],
            '_property_bathrooms'        => $data['bathrooms'],
            '_property_floors'           => $data['floors'],
            '_property_floor_number'     => $data['floor_number'],
            '_property_year_built'       => $data['year_built'],
            '_property_orientation'      => $data['orientation'],
            '_property_address'          => $data['address'],
            '_property_postal_code'      => $location['postal_code'],
            '_property_city'             => $location['city'],
            '_property_latitude'         => $location['lat'],
            '_property_longitude'        => $location['lng'],
            '_property_reference'        => $ref,
            '_property_cadastral_ref'    => strtoupper(substr(md5($ref), 0, 14)),
            '_property_availability'     => $availability,
            '_property_gallery'          => $gallery_ids,
            '_property_floor_plan'       => '',
            '_property_virtual_tour_url' => '',
            '_property_video_url'        => '',
            '_property_agent_id'         => $agent_id,
        ];

        foreach ($meta as $key => $value) {
            update_post_meta($post_id, $key, $value);
        }

        return $data['title'];
    }

    private function createProperty(string $type, string $operation): bool
    {
        return $this->createPropertyWithTitle($type, $operation) !== null;
    }

    private function generatePropertyData(string $type, string $operation, array $location): array
    {
        $config = $this->getTypeConfig($type);
        $rooms = rand($config['rooms_min'], $config['rooms_max']);
        $bathrooms = max(1, (int) ceil($rooms / 2));
        $built_area = rand($config['area_min'], $config['area_max']);
        $price = $this->calculatePrice($type, $operation, $location['city'], $built_area);
        $year_built = rand($config['year_min'], $config['year_max']);

        $orientations = ['norte', 'sur', 'este', 'oeste', 'norte-sur', 'este-oeste'];
        $statuses = ['Obra Nueva', 'Segunda Mano', 'Reformado', 'Buen Estado'];
        $energies = ['A', 'B', 'C', 'D', 'E', 'F'];

        if ($year_built >= 2020) {
            $statuses = ['Obra Nueva', 'Buen Estado'];
            $energies = ['A', 'B', 'C'];
        }

        $all_features = [
            'Ascensor', 'Terraza', 'Balcón', 'Aire Acondicionado', 'Calefacción',
            'Cocina Equipada', 'Armarios Empotrados', 'Trastero',
        ];
        $extra_features = ['Piscina', 'Garaje', 'Jardín', 'Portero', 'Seguridad 24h', 'Gimnasio', 'Zona Comunitaria', 'Parking', 'Amueblado'];

        // Seleccionar 3-6 características
        shuffle($all_features);
        $features = array_slice($all_features, 0, rand(2, 4));
        shuffle($extra_features);
        $features = array_merge($features, array_slice($extra_features, 0, rand(1, 3)));

        $op_label = $operation === 'Alquiler' ? 'en alquiler' : ($operation === 'Alquiler Vacacional' ? 'vacacional' : 'en venta');
        $title = $this->generateTitle($type, $location, $op_label, $rooms, $built_area);

        return [
            'title'        => $title,
            'content'      => $this->generateDescription($type, $rooms, $bathrooms, $built_area, $location, $features),
            'excerpt'      => sprintf('%s de %d m² con %d habitaciones en %s.', $type, $built_area, $rooms, $location['zone']),
            'price'        => $price,
            'price_before' => rand(0, 3) === 0 ? (int) ($price * 1.1) : '',
            'built_area'   => $built_area,
            'plot_area'    => in_array($type, ['Casa', 'Chalet', 'Terreno']) ? rand($built_area, $built_area * 3) : 0,
            'rooms'        => $rooms,
            'bathrooms'    => $bathrooms,
            'floors'       => in_array($type, ['Casa', 'Chalet', 'Dúplex']) ? rand(2, 3) : 1,
            'floor_number' => in_array($type, ['Apartamento', 'Ático', 'Estudio', 'Oficina']) ? (string) rand(1, 8) : '',
            'year_built'   => $year_built,
            'orientation'  => $orientations[array_rand($orientations)],
            'address'      => $this->generateAddress($location),
            'features'     => $features,
            'status'       => $statuses[array_rand($statuses)],
            'energy'       => $energies[array_rand($energies)],
        ];
    }

    private function generateTitle(string $type, array $location, string $op_label, int $rooms, int $area): string
    {
        $adjectives = ['Amplio', 'Luminoso', 'Acogedor', 'Moderno', 'Elegante', 'Espectacular', 'Magnífico', 'Bonito', 'Céntrico', 'Exclusivo'];
        $adj = $adjectives[array_rand($adjectives)];

        $templates = [
            "$adj $type $op_label en {$location['zone']}, {$location['city']}",
            "$type de $rooms habitaciones en {$location['zone']}",
            "$adj $type de {$area}m² en {$location['district']}, {$location['city']}",
            "$type $op_label en {$location['district']} — {$rooms} hab. {$area}m²",
        ];

        return $templates[array_rand($templates)];
    }

    private function generateDescription(string $type, int $rooms, int $bathrooms, int $area, array $location, array $features): string
    {
        $features_text = implode(', ', array_slice($features, 0, -1)) . ' y ' . end($features);

        $paragraphs = [
            sprintf(
                'Presentamos este magnífico %s de %d metros cuadrados situado en una de las mejores zonas de %s, concretamente en %s. La propiedad cuenta con %d habitaciones y %d baños, distribuidos de manera funcional para aprovechar al máximo cada espacio.',
                strtolower($type), $area, $location['city'], $location['zone'], $rooms, $bathrooms
            ),
            sprintf(
                'Entre las características más destacadas encontramos: %s. La vivienda ha sido cuidada con esmero y se encuentra en excelente estado de conservación, lista para entrar a vivir.',
                $features_text
            ),
            sprintf(
                'La ubicación es inmejorable, en el barrio de %s, con todos los servicios a su alrededor: transporte público, colegios, supermercados, parques y zonas de ocio. Una oportunidad única para quienes buscan calidad de vida en %s.',
                $location['zone'], $location['city']
            ),
            'No dude en contactarnos para concertar una visita. Nuestro equipo de profesionales estará encantado de atenderle y resolver todas sus dudas sobre esta propiedad.',
        ];

        return implode("\n\n", $paragraphs);
    }

    private function calculatePrice(string $type, string $operation, string $city, int $area): int
    {
        // Precio base por m² según ciudad
        $city_multiplier = match ($city) {
            'Madrid'    => 4500,
            'Barcelona' => 4200,
            'Valencia'  => 2200,
            'Sevilla'   => 2000,
            'Málaga'    => 2800,
            default     => 2000,
        };

        // Multiplicador según tipo
        $type_multiplier = match ($type) {
            'Ático', 'Chalet'          => 1.4,
            'Dúplex'                   => 1.2,
            'Apartamento', 'Casa'      => 1.0,
            'Estudio'                  => 0.9,
            'Local Comercial', 'Oficina' => 0.8,
            'Nave Industrial'          => 0.4,
            'Terreno'                  => 0.3,
            default                    => 1.0,
        };

        $base_price = (int) ($area * $city_multiplier * $type_multiplier);

        if ($operation === 'Alquiler') {
            return (int) ($base_price * 0.004); // ~0.4% del precio de venta mensual
        }
        if ($operation === 'Alquiler Vacacional') {
            return (int) ($base_price * 0.001); // precio por noche aproximado
        }

        // Añadir variación ±15%
        $variation = rand(-15, 15) / 100;
        return (int) ($base_price * (1 + $variation));
    }

    private function generateAddress(array $location): string
    {
        $streets = [
            'Calle Mayor', 'Calle del Prado', 'Avenida de la Constitución', 'Paseo de la Castellana',
            'Calle Gran Vía', 'Calle Serrano', 'Avenida Diagonal', 'Calle Valencia',
            'Paseo de Gracia', 'Rambla de Catalunya', 'Calle Alcalá', 'Calle Fuencarral',
            'Calle Princesa', 'Calle Atocha', 'Calle Velázquez', 'Calle Goya',
            'Calle Santa María', 'Avenida de Andalucía', 'Calle San Fernando', 'Calle Larios',
        ];

        return sprintf('%s, %d', $streets[array_rand($streets)], rand(1, 120));
    }

    private function getRandomLocation(): array
    {
        $locations = [
            ['city' => 'Madrid', 'district' => 'Centro', 'zone' => 'Sol', 'lat' => '40.4168', 'lng' => '-3.7038', 'postal_code' => '28013'],
            ['city' => 'Madrid', 'district' => 'Centro', 'zone' => 'Malasaña', 'lat' => '40.4264', 'lng' => '-3.7053', 'postal_code' => '28004'],
            ['city' => 'Madrid', 'district' => 'Centro', 'zone' => 'Chueca', 'lat' => '40.4224', 'lng' => '-3.6978', 'postal_code' => '28004'],
            ['city' => 'Madrid', 'district' => 'Centro', 'zone' => 'La Latina', 'lat' => '40.4117', 'lng' => '-3.7122', 'postal_code' => '28005'],
            ['city' => 'Madrid', 'district' => 'Chamberí', 'zone' => 'Trafalgar', 'lat' => '40.4330', 'lng' => '-3.7020', 'postal_code' => '28010'],
            ['city' => 'Madrid', 'district' => 'Chamberí', 'zone' => 'Ríos Rosas', 'lat' => '40.4410', 'lng' => '-3.6970', 'postal_code' => '28003'],
            ['city' => 'Madrid', 'district' => 'Salamanca', 'zone' => 'Recoletos', 'lat' => '40.4230', 'lng' => '-3.6880', 'postal_code' => '28001'],
            ['city' => 'Madrid', 'district' => 'Salamanca', 'zone' => 'Goya', 'lat' => '40.4250', 'lng' => '-3.6780', 'postal_code' => '28001'],
            ['city' => 'Barcelona', 'district' => 'Eixample', 'zone' => 'Dreta de l\'Eixample', 'lat' => '41.3917', 'lng' => '2.1700', 'postal_code' => '08009'],
            ['city' => 'Barcelona', 'district' => 'Eixample', 'zone' => 'Esquerra de l\'Eixample', 'lat' => '41.3870', 'lng' => '2.1540', 'postal_code' => '08011'],
            ['city' => 'Barcelona', 'district' => 'Gràcia', 'zone' => 'Vila de Gràcia', 'lat' => '41.4016', 'lng' => '2.1568', 'postal_code' => '08012'],
            ['city' => 'Barcelona', 'district' => 'Ciutat Vella', 'zone' => 'El Born', 'lat' => '41.3851', 'lng' => '2.1826', 'postal_code' => '08003'],
            ['city' => 'Barcelona', 'district' => 'Ciutat Vella', 'zone' => 'Barrio Gótico', 'lat' => '41.3827', 'lng' => '2.1767', 'postal_code' => '08002'],
            ['city' => 'Valencia', 'district' => 'Ciutat Vella', 'zone' => 'El Carmen', 'lat' => '39.4785', 'lng' => '-0.3810', 'postal_code' => '46003'],
            ['city' => 'Valencia', 'district' => 'Ruzafa', 'zone' => 'Ruzafa', 'lat' => '39.4610', 'lng' => '-0.3730', 'postal_code' => '46006'],
            ['city' => 'Sevilla', 'district' => 'Centro', 'zone' => 'Santa Cruz', 'lat' => '37.3861', 'lng' => '-5.9885', 'postal_code' => '41004'],
            ['city' => 'Málaga', 'district' => 'Centro Histórico', 'zone' => 'Centro Histórico', 'lat' => '36.7213', 'lng' => '-4.4214', 'postal_code' => '29015'],
        ];

        $loc = $locations[array_rand($locations)];
        $loc['terms'] = [$loc['city'], $loc['district'], $loc['zone']];

        return $loc;
    }

    private function getRandomAvailability(): string
    {
        $rand = rand(1, 100);
        if ($rand <= 80) {
            return 'disponible';
        }
        if ($rand <= 90) {
            return 'reservada';
        }
        return rand(0, 1) ? 'vendida' : 'alquilada';
    }

    private function getTypeConfig(string $type): array
    {
        return match ($type) {
            'Apartamento'    => ['rooms_min' => 1, 'rooms_max' => 4, 'area_min' => 45, 'area_max' => 150, 'year_min' => 1970, 'year_max' => 2025],
            'Casa'           => ['rooms_min' => 3, 'rooms_max' => 6, 'area_min' => 120, 'area_max' => 350, 'year_min' => 1960, 'year_max' => 2024],
            'Chalet'         => ['rooms_min' => 4, 'rooms_max' => 7, 'area_min' => 200, 'area_max' => 600, 'year_min' => 1980, 'year_max' => 2025],
            'Dúplex'         => ['rooms_min' => 3, 'rooms_max' => 5, 'area_min' => 100, 'area_max' => 250, 'year_min' => 1990, 'year_max' => 2025],
            'Ático'          => ['rooms_min' => 2, 'rooms_max' => 4, 'area_min' => 80, 'area_max' => 200, 'year_min' => 1985, 'year_max' => 2025],
            'Estudio'        => ['rooms_min' => 1, 'rooms_max' => 1, 'area_min' => 25, 'area_max' => 50, 'year_min' => 1980, 'year_max' => 2025],
            'Local Comercial' => ['rooms_min' => 0, 'rooms_max' => 2, 'area_min' => 50, 'area_max' => 300, 'year_min' => 1970, 'year_max' => 2020],
            'Oficina'        => ['rooms_min' => 0, 'rooms_max' => 3, 'area_min' => 40, 'area_max' => 200, 'year_min' => 1980, 'year_max' => 2025],
            'Terreno'        => ['rooms_min' => 0, 'rooms_max' => 0, 'area_min' => 200, 'area_max' => 5000, 'year_min' => 2020, 'year_max' => 2025],
            'Nave Industrial' => ['rooms_min' => 0, 'rooms_max' => 1, 'area_min' => 300, 'area_max' => 2000, 'year_min' => 1990, 'year_max' => 2020],
            default          => ['rooms_min' => 1, 'rooms_max' => 3, 'area_min' => 50, 'area_max' => 150, 'year_min' => 1980, 'year_max' => 2025],
        };
    }

    private function getImageQuery(string $type): string
    {
        return match ($type) {
            'Apartamento'     => 'modern apartment interior living room',
            'Casa'            => 'house exterior residential architecture',
            'Chalet'          => 'luxury villa exterior pool garden',
            'Dúplex'          => 'duplex apartment modern interior',
            'Ático'           => 'penthouse terrace city views',
            'Estudio'         => 'studio apartment modern small',
            'Local Comercial' => 'commercial retail space storefront',
            'Oficina'         => 'modern office space interior',
            'Terreno'         => 'land plot empty terrain',
            'Nave Industrial' => 'warehouse industrial building',
            default           => 'real estate property interior',
        };
    }

    private function getDistribution(): array
    {
        return [
            ['type' => 'Apartamento', 'count' => 15, 'operations' => ['Venta','Venta','Venta','Venta','Venta','Venta','Venta','Venta','Alquiler','Alquiler','Alquiler','Alquiler','Alquiler','Alquiler Vacacional','Alquiler Vacacional']],
            ['type' => 'Casa', 'count' => 10, 'operations' => ['Venta','Venta','Venta','Venta','Venta','Venta','Alquiler','Alquiler','Alquiler','Alquiler']],
            ['type' => 'Chalet', 'count' => 5, 'operations' => ['Venta','Venta','Venta','Alquiler','Alquiler']],
            ['type' => 'Ático', 'count' => 4, 'operations' => ['Venta','Venta','Venta','Alquiler']],
            ['type' => 'Local Comercial', 'count' => 3, 'operations' => ['Venta','Venta','Alquiler']],
            ['type' => 'Oficina', 'count' => 3, 'operations' => ['Venta','Alquiler','Alquiler']],
            ['type' => 'Terreno', 'count' => 3, 'operations' => ['Venta','Venta','Venta']],
            ['type' => 'Estudio', 'count' => 3, 'operations' => ['Venta','Alquiler','Alquiler']],
            ['type' => 'Dúplex', 'count' => 2, 'operations' => ['Venta','Alquiler']],
            ['type' => 'Nave Industrial', 'count' => 2, 'operations' => ['Venta','Alquiler']],
        ];
    }
}
