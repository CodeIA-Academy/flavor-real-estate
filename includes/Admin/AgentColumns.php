<?php
/**
 * Columnas personalizadas en el listado de Agentes.
 *
 * @package Flavor\RealEstate\Admin
 */

namespace Flavor\RealEstate\Admin;

defined('ABSPATH') || exit;

class AgentColumns
{
    public function addColumns(array $columns): array
    {
        $new = [];
        foreach ($columns as $key => $label) {
            if ($key === 'cb') {
                $new[$key] = $label;
                $new['agent_photo'] = __('Foto', 'flavor-real-estate');
                continue;
            }
            if ($key === 'title') {
                $new[$key] = $label;
                $new['agent_phone']           = __('Teléfono', 'flavor-real-estate');
                $new['agent_email']           = __('Email', 'flavor-real-estate');
                $new['agent_specialization']  = __('Especialización', 'flavor-real-estate');
                $new['agent_properties_count'] = __('Propiedades', 'flavor-real-estate');
                continue;
            }
            // Omitir columna de taxonomía auto-generada
            if ($key === 'taxonomy-agent_specialization') {
                continue;
            }
            $new[$key] = $label;
        }
        return $new;
    }

    public function renderColumn(string $column, int $post_id): void
    {
        switch ($column) {
            case 'agent_photo':
                if (has_post_thumbnail($post_id)) {
                    echo get_the_post_thumbnail($post_id, [50, 50], ['class' => 'flavor-re-column-thumb flavor-re-column-thumb--round']);
                } else {
                    echo '<span class="flavor-re-column-thumb flavor-re-column-thumb--round flavor-re-column-thumb--empty dashicons dashicons-admin-users"></span>';
                }
                break;

            case 'agent_phone':
                $phone = get_post_meta($post_id, '_agent_phone', true);
                echo $phone ? esc_html($phone) : '—';
                break;

            case 'agent_email':
                $email = get_post_meta($post_id, '_agent_email', true);
                if ($email) {
                    printf('<a href="mailto:%s">%s</a>', esc_attr($email), esc_html($email));
                } else {
                    echo '—';
                }
                break;

            case 'agent_specialization':
                $terms = get_the_terms($post_id, 'agent_specialization');
                if ($terms && !is_wp_error($terms)) {
                    echo esc_html(implode(', ', wp_list_pluck($terms, 'name')));
                } else {
                    echo '—';
                }
                break;

            case 'agent_properties_count':
                $count = $this->getPropertiesCount($post_id);
                if ($count > 0) {
                    printf(
                        '<a href="%s">%d</a>',
                        esc_url(admin_url('edit.php?post_type=property&meta_key=_property_agent_id&meta_value=' . $post_id)),
                        $count
                    );
                } else {
                    echo '0';
                }
                break;
        }
    }

    public function sortableColumns(array $columns): array
    {
        $columns['agent_properties_count'] = 'agent_properties_count';
        return $columns;
    }

    public function orderbyColumn(\WP_Query $query): void
    {
        if (!is_admin() || !$query->is_main_query()) {
            return;
        }
        if ($query->get('post_type') !== 'flavor_agent') {
            return;
        }
        // El ordenamiento por conteo de propiedades requiere un query más complejo
        // Se mantiene simple por ahora
    }

    private function getPropertiesCount(int $agent_id): int
    {
        $query = new \WP_Query([
            'post_type'      => 'property',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'meta_key'       => '_property_agent_id',
            'meta_value'     => $agent_id,
            'fields'         => 'ids',
            'no_found_rows'  => true,
        ]);
        return $query->post_count;
    }
}
