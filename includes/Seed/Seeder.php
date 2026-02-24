<?php
/**
 * Orquestador del seeding de datos de prueba con soporte para ejecución por pasos.
 *
 * @package Flavor\RealEstate\Seed
 */

namespace Flavor\RealEstate\Seed;

defined('ABSPATH') || exit;

class Seeder
{
    private const SEED_OPTION = 'flavor_re_seeded';
    private const AGENTS_OPTION = 'flavor_re_seed_agent_ids';
    private const COUNTER_OPTION = 'flavor_re_seed_counter';

    /**
     * Pasos del proceso de seeding.
     * Cada paso es un array con label (para la UI) y tipo de acción.
     */
    public static function getSteps(): array
    {
        return [
            ['action' => 'agents',    'label' => 'Creando agentes (8)',               'type' => 'agents'],
            ['action' => 'props',     'label' => 'Apartamentos (15)',                 'type' => 'Apartamento',    'count' => 15],
            ['action' => 'props',     'label' => 'Casas (10)',                        'type' => 'Casa',           'count' => 10],
            ['action' => 'props',     'label' => 'Chalets (5)',                       'type' => 'Chalet',         'count' => 5],
            ['action' => 'props',     'label' => 'Áticos (4)',                        'type' => 'Ático',          'count' => 4],
            ['action' => 'props',     'label' => 'Locales Comerciales (3)',           'type' => 'Local Comercial','count' => 3],
            ['action' => 'props',     'label' => 'Oficinas (3)',                      'type' => 'Oficina',        'count' => 3],
            ['action' => 'props',     'label' => 'Terrenos (3)',                      'type' => 'Terreno',        'count' => 3],
            ['action' => 'props',     'label' => 'Estudios (3)',                      'type' => 'Estudio',        'count' => 3],
            ['action' => 'props',     'label' => 'Dúplex (2)',                        'type' => 'Dúplex',         'count' => 2],
            ['action' => 'props',     'label' => 'Naves Industriales (2)',            'type' => 'Nave Industrial','count' => 2],
        ];
    }

    public function isSeeded(): bool
    {
        return (bool) get_option(self::SEED_OPTION, false);
    }

    /**
     * Ejecuta un paso específico del seeding.
     *
     * @param int $step Índice del paso (0-based)
     * @return array Resultado con info para la UI
     */
    public function runStep(int $step): array
    {
        $steps = self::getSteps();
        $total_steps = count($steps);

        if ($step < 0 || $step >= $total_steps) {
            return ['success' => false, 'message' => __('Paso inválido.', 'flavor-real-estate')];
        }

        if ($step === 0 && $this->isSeeded()) {
            return ['success' => false, 'message' => __('Los datos de prueba ya existen.', 'flavor-real-estate')];
        }

        $current = $steps[$step];

        if ($current['action'] === 'agents') {
            return $this->stepAgents($step, $total_steps);
        }

        return $this->stepProperties($step, $total_steps, $current);
    }

    /**
     * Paso: Crear agentes.
     */
    private function stepAgents(int $step, int $total_steps): array
    {
        // Resetear contador de propiedades
        update_option(self::COUNTER_OPTION, 0);

        $agentSeeder = new AgentSeeder();
        $agent_ids = $agentSeeder->seed();

        // Guardar IDs de agentes para pasos posteriores
        update_option(self::AGENTS_OPTION, $agent_ids);

        return [
            'success'     => true,
            'step'        => $step,
            'total_steps' => $total_steps,
            'message'     => sprintf(
                __('Creados %d agentes con perfiles completos.', 'flavor-real-estate'),
                count($agent_ids)
            ),
            'details'     => $this->getAgentNames($agent_ids),
            'done'        => false,
        ];
    }

    /**
     * Paso: Crear propiedades de un tipo.
     */
    private function stepProperties(int $step, int $total_steps, array $config): array
    {
        $agent_ids = get_option(self::AGENTS_OPTION, []);
        $counter = (int) get_option(self::COUNTER_OPTION, 0);

        $propertySeeder = new PropertySeeder($agent_ids, $counter);
        $operations = $this->getOperationsForType($config['type'], $config['count']);
        $result = $propertySeeder->seedBatch($config['type'], $operations);

        // Actualizar contador global
        update_option(self::COUNTER_OPTION, $result['counter']);

        $is_last = ($step === $total_steps - 1);

        // Si es el último paso, marcar como seeded y limpiar temporales
        if ($is_last) {
            update_option(self::SEED_OPTION, true);
            delete_option(self::AGENTS_OPTION);
            delete_option(self::COUNTER_OPTION);
        }

        return [
            'success'     => true,
            'step'        => $step,
            'total_steps' => $total_steps,
            'message'     => sprintf(
                __('Creadas %d %s.', 'flavor-real-estate'),
                $result['created'],
                strtolower($config['type']) . ($result['created'] !== 1 ? 's' : '')
            ),
            'details'     => $result['titles'],
            'done'        => $is_last,
        ];
    }

    /**
     * Devuelve las operaciones (Venta/Alquiler) para cada tipo.
     */
    private function getOperationsForType(string $type, int $count): array
    {
        $map = [
            'Apartamento'     => ['Venta','Venta','Venta','Venta','Venta','Venta','Venta','Venta','Alquiler','Alquiler','Alquiler','Alquiler','Alquiler','Alquiler Vacacional','Alquiler Vacacional'],
            'Casa'            => ['Venta','Venta','Venta','Venta','Venta','Venta','Alquiler','Alquiler','Alquiler','Alquiler'],
            'Chalet'          => ['Venta','Venta','Venta','Alquiler','Alquiler'],
            'Ático'           => ['Venta','Venta','Venta','Alquiler'],
            'Local Comercial' => ['Venta','Venta','Alquiler'],
            'Oficina'         => ['Venta','Alquiler','Alquiler'],
            'Terreno'         => ['Venta','Venta','Venta'],
            'Estudio'         => ['Venta','Alquiler','Alquiler'],
            'Dúplex'          => ['Venta','Alquiler'],
            'Nave Industrial' => ['Venta','Alquiler'],
        ];

        return array_slice($map[$type] ?? array_fill(0, $count, 'Venta'), 0, $count);
    }

    /**
     * Obtiene los nombres de los agentes creados.
     */
    private function getAgentNames(array $ids): array
    {
        $names = [];
        foreach ($ids as $id) {
            $names[] = get_the_title($id);
        }
        return $names;
    }

    /**
     * Elimina todos los datos de prueba.
     */
    public function clean(): array
    {
        // Eliminar imágenes de seed del Media Library primero
        $attachments = get_posts([
            'post_type'      => 'attachment',
            'posts_per_page' => -1,
            'post_status'    => 'any',
            'meta_key'       => '_flavor_re_seed',
            'meta_value'     => '1',
            'fields'         => 'ids',
        ]);
        foreach ($attachments as $id) {
            wp_delete_attachment($id, true);
        }

        // Eliminar propiedades con meta '_flavor_re_seed'
        $properties = get_posts([
            'post_type'      => 'property',
            'posts_per_page' => -1,
            'post_status'    => 'any',
            'meta_key'       => '_flavor_re_seed',
            'meta_value'     => '1',
            'fields'         => 'ids',
        ]);
        foreach ($properties as $id) {
            wp_delete_post($id, true);
        }

        // Eliminar agentes con meta '_flavor_re_seed'
        $agents = get_posts([
            'post_type'      => 'flavor_agent',
            'posts_per_page' => -1,
            'post_status'    => 'any',
            'meta_key'       => '_flavor_re_seed',
            'meta_value'     => '1',
            'fields'         => 'ids',
        ]);
        foreach ($agents as $id) {
            wp_delete_post($id, true);
        }

        delete_option(self::SEED_OPTION);
        delete_option(self::AGENTS_OPTION);
        delete_option(self::COUNTER_OPTION);

        return [
            'success' => true,
            'message' => sprintf(
                __('Se han eliminado %d propiedades, %d agentes y %d imágenes de prueba.', 'flavor-real-estate'),
                count($properties),
                count($agents),
                count($attachments)
            ),
        ];
    }

    /**
     * Handler AJAX: Ejecuta un paso del seeding.
     */
    public function handleAjaxSeed(): void
    {
        check_ajax_referer('flavor_re_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('No tienes permisos.', 'flavor-real-estate')]);
        }

        // Aumentar tiempo de ejecución para descargar imágenes de Unsplash
        @set_time_limit(300);

        $step = isset($_POST['step']) ? absint($_POST['step']) : 0;
        $result = $this->runStep($step);

        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }

    /**
     * Handler AJAX: Elimina datos de prueba.
     */
    public function handleAjaxClean(): void
    {
        check_ajax_referer('flavor_re_nonce', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(['message' => __('No tienes permisos.', 'flavor-real-estate')]);
        }

        $result = $this->clean();
        if ($result['success']) {
            wp_send_json_success($result);
        } else {
            wp_send_json_error($result);
        }
    }
}
