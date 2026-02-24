<?php
/**
 * Plugin Name: Flavor Real Estate
 * Plugin URI:  https://sn4p.dev
 * Description: Plugin de gestión inmobiliaria completo para WordPress. Gestiona propiedades, agentes, taxonomías y configuración de la inmobiliaria.
 * Version:     0.1.0
 * Author:      sn4p.dev
 * Author URI:  https://sn4p.dev
 * License:     GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: flavor-real-estate
 * Domain Path: /languages
 * Requires at least: 6.0
 * Requires PHP: 8.0
 *
 * @package Flavor\RealEstate
 */

defined('ABSPATH') || exit;

// Constantes del plugin
define('FLAVOR_RE_VERSION', '0.1.0');
define('FLAVOR_RE_PATH', plugin_dir_path(__FILE__));
define('FLAVOR_RE_URL', plugin_dir_url(__FILE__));
define('FLAVOR_RE_BASENAME', plugin_basename(__FILE__));
define('FLAVOR_RE_SLUG', 'flavor-real-estate');

// Verificar versión mínima de PHP
if (version_compare(PHP_VERSION, '8.0', '<')) {
    add_action('admin_notices', function () {
        printf(
            '<div class="notice notice-error"><p>%s</p></div>',
            esc_html__('Flavor Real Estate requiere PHP 8.0 o superior.', 'flavor-real-estate')
        );
    });
    return;
}

// Autoloader de Composer
if (file_exists(FLAVOR_RE_PATH . 'vendor/autoload.php')) {
    require_once FLAVOR_RE_PATH . 'vendor/autoload.php';
} else {
    // Autoloader manual como fallback
    spl_autoload_register(function (string $class): void {
        $prefix = 'Flavor\\RealEstate\\';
        $base_dir = FLAVOR_RE_PATH . 'includes/';

        $len = strlen($prefix);
        if (strncmp($prefix, $class, $len) !== 0) {
            return;
        }

        $relative_class = substr($class, $len);
        $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    });
}

// Hooks de activación y desactivación
register_activation_hook(__FILE__, ['Flavor\\RealEstate\\Activator', 'activate']);
register_deactivation_hook(__FILE__, ['Flavor\\RealEstate\\Deactivator', 'deactivate']);

// Inicializar el plugin
add_action('plugins_loaded', function (): void {
    \Flavor\RealEstate\Plugin::init();
});
