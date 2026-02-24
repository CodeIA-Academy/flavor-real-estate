<?php
/**
 * Seeder de agentes de prueba.
 *
 * @package Flavor\RealEstate\Seed
 */

namespace Flavor\RealEstate\Seed;

defined('ABSPATH') || exit;

class AgentSeeder
{
    private ImageDownloader $imageDownloader;

    public function __construct()
    {
        $this->imageDownloader = new ImageDownloader();
    }

    /**
     * Crea 8 agentes de prueba y devuelve sus IDs.
     *
     * @return int[]
     */
    public function seed(): array
    {
        $agents = $this->getAgentsData();
        $ids = [];

        foreach ($agents as $agent) {
            $post_id = wp_insert_post([
                'post_type'    => 'flavor_agent',
                'post_title'   => $agent['name'],
                'post_content' => $agent['bio'],
                'post_status'  => 'publish',
            ]);

            if (is_wp_error($post_id)) {
                continue;
            }

            // Marcar como dato de prueba
            update_post_meta($post_id, '_flavor_re_seed', '1');

            // Meta fields
            foreach ($agent['meta'] as $key => $value) {
                update_post_meta($post_id, $key, $value);
            }

            // Taxonomías
            if (!empty($agent['specializations'])) {
                wp_set_object_terms($post_id, $agent['specializations'], 'agent_specialization');
            }

            // Foto de perfil desde Unsplash
            $photo_query = $agent['photo_query'] ?? 'professional portrait business';
            $photo_id = $this->imageDownloader->downloadAgentPhoto($photo_query, $post_id);
            if ($photo_id) {
                set_post_thumbnail($post_id, $photo_id);
            }

            $ids[] = $post_id;
        }

        return $ids;
    }

    private function getAgentsData(): array
    {
        return [
            [
                'name' => 'María García López',
                'bio'  => 'Agente inmobiliaria con más de 12 años de experiencia en el sector residencial de lujo. Especializada en propiedades exclusivas en las mejores zonas de Madrid. Su profundo conocimiento del mercado y atención personalizada garantizan una experiencia excepcional para cada cliente.',
                'meta' => [
                    '_agent_phone'            => '+34 912 345 678',
                    '_agent_phone_secondary'  => '+34 612 345 678',
                    '_agent_email'            => 'maria.garcia@flavorinmobiliaria.es',
                    '_agent_license'          => 'AICAT-2015-0892',
                    '_agent_experience_years' => 12,
                    '_agent_languages'        => 'Español, Inglés, Francés',
                    '_agent_position'         => 'Directora Comercial',
                    '_agent_facebook'         => 'https://facebook.com/mariagarcia.re',
                    '_agent_instagram'        => 'https://instagram.com/mariagarcia_re',
                    '_agent_linkedin'         => 'https://linkedin.com/in/mariagarcia-re',
                    '_agent_twitter'          => '',
                    '_agent_whatsapp'         => '+34612345678',
                ],
                'specializations' => ['Residencial', 'Lujo'],
                'photo_query' => 'professional woman business portrait headshot',
            ],
            [
                'name' => 'Carlos Rodríguez Martín',
                'bio'  => 'Especialista en inversiones inmobiliarias y propiedades comerciales. Carlos cuenta con una sólida formación en finanzas y más de 8 años asesorando a inversores nacionales e internacionales en la adquisición de activos inmobiliarios rentables.',
                'meta' => [
                    '_agent_phone'            => '+34 913 456 789',
                    '_agent_phone_secondary'  => '',
                    '_agent_email'            => 'carlos.rodriguez@flavorinmobiliaria.es',
                    '_agent_license'          => 'AICAT-2017-1245',
                    '_agent_experience_years' => 8,
                    '_agent_languages'        => 'Español, Inglés',
                    '_agent_position'         => 'Director de Inversiones',
                    '_agent_facebook'         => '',
                    '_agent_instagram'        => '',
                    '_agent_linkedin'         => 'https://linkedin.com/in/carlosrodriguez-re',
                    '_agent_twitter'          => 'https://x.com/carlos_re',
                    '_agent_whatsapp'         => '+34623456789',
                ],
                'specializations' => ['Comercial', 'Inversiones'],
                'photo_query' => 'professional man business suit portrait',
            ],
            [
                'name' => 'Ana Fernández Torres',
                'bio'  => 'Apasionada por el sector inmobiliario, Ana se especializa en alquileres residenciales y vacacionales. Su dedicación y cercanía con los clientes la convierten en una referencia para quienes buscan el hogar perfecto en Barcelona y alrededores.',
                'meta' => [
                    '_agent_phone'            => '+34 934 567 890',
                    '_agent_phone_secondary'  => '+34 634 567 890',
                    '_agent_email'            => 'ana.fernandez@flavorinmobiliaria.es',
                    '_agent_license'          => 'AICAT-2018-0567',
                    '_agent_experience_years' => 6,
                    '_agent_languages'        => 'Español, Catalán, Inglés',
                    '_agent_position'         => 'Responsable de Alquileres',
                    '_agent_facebook'         => 'https://facebook.com/anafernandez.re',
                    '_agent_instagram'        => 'https://instagram.com/anafernandez_re',
                    '_agent_linkedin'         => 'https://linkedin.com/in/anafernandez-re',
                    '_agent_twitter'          => '',
                    '_agent_whatsapp'         => '+34634567890',
                ],
                'specializations' => ['Residencial', 'Alquiler'],
                'photo_query' => 'young woman professional smiling portrait',
            ],
            [
                'name' => 'Javier Moreno Ruiz',
                'bio'  => 'Agente senior con amplia experiencia en el mercado industrial y comercial de Valencia. Javier ha gestionado operaciones de gran envergadura y mantiene una extensa red de contactos en el sector empresarial.',
                'meta' => [
                    '_agent_phone'            => '+34 965 678 901',
                    '_agent_phone_secondary'  => '',
                    '_agent_email'            => 'javier.moreno@flavorinmobiliaria.es',
                    '_agent_license'          => 'AICAT-2014-0334',
                    '_agent_experience_years' => 15,
                    '_agent_languages'        => 'Español, Inglés, Alemán',
                    '_agent_position'         => 'Director de Industrial',
                    '_agent_facebook'         => '',
                    '_agent_instagram'        => '',
                    '_agent_linkedin'         => 'https://linkedin.com/in/javiermoreno-re',
                    '_agent_twitter'          => '',
                    '_agent_whatsapp'         => '+34645678901',
                ],
                'specializations' => ['Industrial', 'Comercial'],
                'photo_query' => 'mature man professional confident portrait',
            ],
            [
                'name' => 'Laura Sánchez Navarro',
                'bio'  => 'Con 10 años de trayectoria, Laura se ha consolidado como una de las mejores agentes de propiedades residenciales en Madrid. Su enfoque consultivo y su profundo conocimiento de los barrios madrileños la hacen indispensable para encontrar el hogar ideal.',
                'meta' => [
                    '_agent_phone'            => '+34 914 789 012',
                    '_agent_phone_secondary'  => '+34 654 789 012',
                    '_agent_email'            => 'laura.sanchez@flavorinmobiliaria.es',
                    '_agent_license'          => 'AICAT-2016-0721',
                    '_agent_experience_years' => 10,
                    '_agent_languages'        => 'Español, Inglés, Italiano',
                    '_agent_position'         => 'Agente Senior',
                    '_agent_facebook'         => 'https://facebook.com/laurasanchez.re',
                    '_agent_instagram'        => 'https://instagram.com/laurasanchez_re',
                    '_agent_linkedin'         => 'https://linkedin.com/in/laurasanchez-re',
                    '_agent_twitter'          => '',
                    '_agent_whatsapp'         => '+34654789012',
                ],
                'specializations' => ['Residencial', 'Lujo'],
                'photo_query' => 'woman real estate agent professional portrait',
            ],
            [
                'name' => 'Pablo Jiménez Herrera',
                'bio'  => 'Pablo es especialista en obra nueva y promociones inmobiliarias. Trabaja estrechamente con promotoras y constructoras para ofrecer a sus clientes las mejores oportunidades en viviendas de nueva construcción en toda España.',
                'meta' => [
                    '_agent_phone'            => '+34 955 890 123',
                    '_agent_phone_secondary'  => '',
                    '_agent_email'            => 'pablo.jimenez@flavorinmobiliaria.es',
                    '_agent_license'          => 'AICAT-2019-0198',
                    '_agent_experience_years' => 5,
                    '_agent_languages'        => 'Español, Portugués',
                    '_agent_position'         => 'Responsable de Obra Nueva',
                    '_agent_facebook'         => '',
                    '_agent_instagram'        => 'https://instagram.com/pablojimenez_re',
                    '_agent_linkedin'         => 'https://linkedin.com/in/pablojimenez-re',
                    '_agent_twitter'          => '',
                    '_agent_whatsapp'         => '+34665890123',
                ],
                'specializations' => ['Residencial', 'Inversiones'],
                'photo_query' => 'young man professional business casual portrait',
            ],
            [
                'name' => 'Elena Ruiz Castillo',
                'bio'  => 'Agente bilingüe especializada en clientes internacionales que buscan propiedades en la Costa del Sol y Málaga. Elena ofrece un servicio integral que incluye asesoramiento legal y fiscal para compradores extranjeros.',
                'meta' => [
                    '_agent_phone'            => '+34 952 901 234',
                    '_agent_phone_secondary'  => '+34 676 901 234',
                    '_agent_email'            => 'elena.ruiz@flavorinmobiliaria.es',
                    '_agent_license'          => 'AICAT-2017-0456',
                    '_agent_experience_years' => 7,
                    '_agent_languages'        => 'Español, Inglés, Ruso',
                    '_agent_position'         => 'Agente Internacional',
                    '_agent_facebook'         => 'https://facebook.com/elenaruiz.re',
                    '_agent_instagram'        => 'https://instagram.com/elenaruiz_re',
                    '_agent_linkedin'         => 'https://linkedin.com/in/elenaruiz-re',
                    '_agent_twitter'          => '',
                    '_agent_whatsapp'         => '+34676901234',
                ],
                'specializations' => ['Residencial', 'Lujo', 'Alquiler'],
                'photo_query' => 'woman professional elegant portrait headshot',
            ],
            [
                'name' => 'Diego Martínez Vega',
                'bio'  => 'Con formación en arquitectura y experiencia en el mercado inmobiliario, Diego aporta una perspectiva única a la hora de valorar y comercializar propiedades. Su ojo técnico es especialmente valorado en la venta de propiedades singulares y de diseño.',
                'meta' => [
                    '_agent_phone'            => '+34 963 012 345',
                    '_agent_phone_secondary'  => '',
                    '_agent_email'            => 'diego.martinez@flavorinmobiliaria.es',
                    '_agent_license'          => 'AICAT-2020-0089',
                    '_agent_experience_years' => 4,
                    '_agent_languages'        => 'Español, Inglés',
                    '_agent_position'         => 'Agente Técnico',
                    '_agent_facebook'         => '',
                    '_agent_instagram'        => 'https://instagram.com/diegomartinez_re',
                    '_agent_linkedin'         => 'https://linkedin.com/in/diegomartinez-re',
                    '_agent_twitter'          => 'https://x.com/diego_re',
                    '_agent_whatsapp'         => '+34687012345',
                ],
                'specializations' => ['Residencial', 'Comercial'],
                'photo_query' => 'man architect professional creative portrait',
            ],
        ];
    }
}
