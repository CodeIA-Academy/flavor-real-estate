<?php
/**
 * Funciones auxiliares del plugin.
 *
 * @package Flavor\RealEstate\Helpers
 */

namespace Flavor\RealEstate\Helpers;

defined('ABSPATH') || exit;

class Helpers
{
    /**
     * Devuelve las opciones de moneda disponibles.
     */
    public static function getCurrencies(): array
    {
        return [
            'EUR' => __('Euro (€)', 'flavor-real-estate'),
            'USD' => __('Dólar ($)', 'flavor-real-estate'),
            'GBP' => __('Libra (£)', 'flavor-real-estate'),
        ];
    }

    /**
     * Devuelve los símbolos de moneda.
     */
    public static function getCurrencySymbol(string $currency): string
    {
        $symbols = ['EUR' => '€', 'USD' => '$', 'GBP' => '£'];
        return $symbols[$currency] ?? '€';
    }

    /**
     * Devuelve las opciones de orientación.
     */
    public static function getOrientations(): array
    {
        return [
            ''         => __('— Seleccionar —', 'flavor-real-estate'),
            'norte'    => __('Norte', 'flavor-real-estate'),
            'sur'      => __('Sur', 'flavor-real-estate'),
            'este'     => __('Este', 'flavor-real-estate'),
            'oeste'    => __('Oeste', 'flavor-real-estate'),
            'norte-sur' => __('Norte-Sur', 'flavor-real-estate'),
            'este-oeste' => __('Este-Oeste', 'flavor-real-estate'),
        ];
    }

    /**
     * Devuelve las opciones de disponibilidad.
     */
    public static function getAvailabilityOptions(): array
    {
        return [
            'disponible' => __('Disponible', 'flavor-real-estate'),
            'reservada'  => __('Reservada', 'flavor-real-estate'),
            'vendida'    => __('Vendida', 'flavor-real-estate'),
            'alquilada'  => __('Alquilada', 'flavor-real-estate'),
            'retirada'   => __('Retirada', 'flavor-real-estate'),
        ];
    }

    /**
     * Formatea un precio con separadores de miles.
     */
    public static function formatPrice(float $price, string $currency = 'EUR'): string
    {
        $symbol = self::getCurrencySymbol($currency);
        return number_format($price, 0, ',', '.') . ' ' . $symbol;
    }

    /**
     * Obtiene los agentes disponibles para un select.
     */
    public static function getAgentsForSelect(): array
    {
        $agents = get_posts([
            'post_type'      => 'flavor_agent',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'title',
            'order'          => 'ASC',
        ]);

        $options = ['' => __('— Sin agente —', 'flavor-real-estate')];
        foreach ($agents as $agent) {
            $options[$agent->ID] = $agent->post_title;
        }

        return $options;
    }
}
