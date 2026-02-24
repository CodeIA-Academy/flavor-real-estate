<?php
/**
 * Columnas personalizadas en el listado de Propiedades.
 *
 * @package Flavor\RealEstate\Admin
 */

namespace Flavor\RealEstate\Admin;

use Flavor\RealEstate\Helpers\Helpers;

defined('ABSPATH') || exit;

class PropertyColumns
{
    public function addColumns(array $columns): array
    {
        $new = [];
        foreach ($columns as $key => $label) {
            if ($key === 'cb') {
                $new[$key] = $label;
                $new['property_thumbnail'] = __('Imagen', 'flavor-real-estate');
                continue;
            }
            if ($key === 'title') {
                $new[$key] = $label;
                $new['property_reference']    = __('Ref.', 'flavor-real-estate');
                $new['property_price']        = __('Precio', 'flavor-real-estate');
                $new['property_operation']    = __('Operación', 'flavor-real-estate');
                $new['property_type_col']     = __('Tipo', 'flavor-real-estate');
                $new['property_location_col'] = __('Ubicación', 'flavor-real-estate');
                $new['property_availability'] = __('Disponibilidad', 'flavor-real-estate');
                $new['property_agent']        = __('Agente', 'flavor-real-estate');
                continue;
            }
            // Omitir las columnas de taxonomía auto-generadas para evitar duplicados
            if (in_array($key, ['taxonomy-property_type', 'taxonomy-operation_type', 'taxonomy-property_location'], true)) {
                continue;
            }
            $new[$key] = $label;
        }
        return $new;
    }

    public function renderColumn(string $column, int $post_id): void
    {
        switch ($column) {
            case 'property_thumbnail':
                if (has_post_thumbnail($post_id)) {
                    echo get_the_post_thumbnail($post_id, [60, 60], ['class' => 'flavor-re-column-thumb']);
                } else {
                    echo '<span class="flavor-re-column-thumb flavor-re-column-thumb--empty dashicons dashicons-format-image"></span>';
                }
                break;

            case 'property_reference':
                echo esc_html(get_post_meta($post_id, '_property_reference', true));
                break;

            case 'property_price':
                $price = get_post_meta($post_id, '_property_price', true);
                $currency = get_post_meta($post_id, '_property_currency', true) ?: 'EUR';
                echo $price ? esc_html(Helpers::formatPrice((float) $price, $currency)) : '—';
                break;

            case 'property_operation':
                $terms = get_the_terms($post_id, 'operation_type');
                if ($terms && !is_wp_error($terms)) {
                    echo esc_html(implode(', ', wp_list_pluck($terms, 'name')));
                } else {
                    echo '—';
                }
                break;

            case 'property_type_col':
                $terms = get_the_terms($post_id, 'property_type');
                if ($terms && !is_wp_error($terms)) {
                    echo esc_html(implode(', ', wp_list_pluck($terms, 'name')));
                } else {
                    echo '—';
                }
                break;

            case 'property_location_col':
                $terms = get_the_terms($post_id, 'property_location');
                if ($terms && !is_wp_error($terms)) {
                    // Mostrar solo el término más profundo (zona/barrio)
                    $deepest = $this->getDeepestTerm($terms);
                    echo esc_html($deepest ? $deepest->name : $terms[0]->name);
                } else {
                    echo '—';
                }
                break;

            case 'property_availability':
                $status = get_post_meta($post_id, '_property_availability', true);
                if ($status) {
                    $labels = Helpers::getAvailabilityOptions();
                    $label = $labels[$status] ?? $status;
                    $class = $this->getAvailabilityClass($status);
                    printf(
                        '<span class="flavor-re-badge flavor-re-badge--%s">%s</span>',
                        esc_attr($class),
                        esc_html($label)
                    );
                } else {
                    echo '—';
                }
                break;

            case 'property_agent':
                $agent_id = get_post_meta($post_id, '_property_agent_id', true);
                if ($agent_id) {
                    $agent = get_post($agent_id);
                    if ($agent) {
                        printf(
                            '<a href="%s">%s</a>',
                            esc_url(get_edit_post_link($agent_id)),
                            esc_html($agent->post_title)
                        );
                    } else {
                        echo '—';
                    }
                } else {
                    echo '—';
                }
                break;
        }
    }

    public function sortableColumns(array $columns): array
    {
        $columns['property_reference'] = '_property_reference';
        $columns['property_price'] = '_property_price';
        return $columns;
    }

    public function orderbyColumn(\WP_Query $query): void
    {
        if (!is_admin() || !$query->is_main_query()) {
            return;
        }
        if ($query->get('post_type') !== 'property') {
            return;
        }

        $orderby = $query->get('orderby');
        if ($orderby === '_property_price') {
            $query->set('meta_key', '_property_price');
            $query->set('orderby', 'meta_value_num');
        } elseif ($orderby === '_property_reference') {
            $query->set('meta_key', '_property_reference');
            $query->set('orderby', 'meta_value');
        }
    }

    private function getDeepestTerm(array $terms): ?\WP_Term
    {
        $deepest = null;
        $max_depth = -1;
        foreach ($terms as $term) {
            $depth = 0;
            $parent = $term->parent;
            while ($parent > 0) {
                $depth++;
                $parent_term = get_term($parent, 'property_location');
                $parent = $parent_term && !is_wp_error($parent_term) ? $parent_term->parent : 0;
            }
            if ($depth > $max_depth) {
                $max_depth = $depth;
                $deepest = $term;
            }
        }
        return $deepest;
    }

    private function getAvailabilityClass(string $status): string
    {
        return match ($status) {
            'disponible' => 'success',
            'reservada'  => 'warning',
            'vendida', 'alquilada' => 'info',
            'retirada'   => 'danger',
            default      => 'default',
        };
    }
}
