<?php
/**
 * Clase principal del plugin Flavor Real Estate.
 *
 * @package Flavor\RealEstate
 */

namespace Flavor\RealEstate;

defined('ABSPATH') || exit;

class Plugin
{
    private static ?Plugin $instance = null;

    public static function init(): Plugin
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function __construct()
    {
        $this->loadTextDomain();
        $this->registerHooks();
    }

    private function loadTextDomain(): void
    {
        load_plugin_textdomain(
            'flavor-real-estate',
            false,
            dirname(FLAVOR_RE_BASENAME) . '/languages'
        );
    }

    private function registerHooks(): void
    {
        // CPTs y Taxonomías
        add_action('init', [new PostTypes\PropertyPostType(), 'register']);
        add_action('init', [new PostTypes\AgentPostType(), 'register']);
        add_action('init', [new Taxonomies\PropertyTaxonomies(), 'register']);
        add_action('init', [new Taxonomies\AgentTaxonomies(), 'register']);

        // Solo en admin
        if (is_admin()) {
            $this->registerAdminHooks();
        }
    }

    private function registerAdminHooks(): void
    {
        // Meta Boxes
        $propertyMetaBox = new MetaBoxes\PropertyMetaBox();
        add_action('add_meta_boxes', [$propertyMetaBox, 'register']);
        add_action('save_post_property', [$propertyMetaBox, 'save'], 10, 2);

        $agentMetaBox = new MetaBoxes\AgentMetaBox();
        add_action('add_meta_boxes', [$agentMetaBox, 'register']);
        add_action('save_post_flavor_agent', [$agentMetaBox, 'save'], 10, 2);

        // Menú y páginas de admin
        $adminMenu = new Admin\AdminMenu();
        add_action('admin_menu', [$adminMenu, 'register']);
        add_action('admin_init', [$adminMenu, 'registerSettings']);

        // Columnas personalizadas
        $propertyColumns = new Admin\PropertyColumns();
        add_filter('manage_property_posts_columns', [$propertyColumns, 'addColumns']);
        add_action('manage_property_posts_custom_column', [$propertyColumns, 'renderColumn'], 10, 2);
        add_filter('manage_edit-property_sortable_columns', [$propertyColumns, 'sortableColumns']);
        add_action('pre_get_posts', [$propertyColumns, 'orderbyColumn']);

        $agentColumns = new Admin\AgentColumns();
        add_filter('manage_flavor_agent_posts_columns', [$agentColumns, 'addColumns']);
        add_action('manage_flavor_agent_posts_custom_column', [$agentColumns, 'renderColumn'], 10, 2);
        add_filter('manage_edit-flavor_agent_sortable_columns', [$agentColumns, 'sortableColumns']);
        add_action('pre_get_posts', [$agentColumns, 'orderbyColumn']);

        // Assets del admin
        add_action('admin_enqueue_scripts', [$this, 'enqueueAdminAssets']);

        // Seeder AJAX
        $seeder = new Seed\Seeder();
        add_action('wp_ajax_flavor_re_seed', [$seeder, 'handleAjaxSeed']);
        add_action('wp_ajax_flavor_re_clean', [$seeder, 'handleAjaxClean']);
    }

    public function enqueueAdminAssets(string $hook): void
    {
        $screen = get_current_screen();
        if (!$screen) {
            return;
        }

        $allowed_screens = [
            'property',
            'flavor_agent',
            'toplevel_page_flavor-re',
            'flavor-re_page_flavor-re-settings',
            'flavor-re_page_flavor-re-tools',
        ];

        $is_plugin_screen = in_array($screen->id, $allowed_screens, true)
            || in_array($screen->post_type, ['property', 'flavor_agent'], true);

        if (!$is_plugin_screen) {
            return;
        }

        wp_enqueue_style(
            'flavor-re-admin',
            FLAVOR_RE_URL . 'admin/css/admin-style.css',
            [],
            FLAVOR_RE_VERSION
        );

        wp_enqueue_script(
            'flavor-re-admin',
            FLAVOR_RE_URL . 'admin/js/admin-script.js',
            ['jquery'],
            FLAVOR_RE_VERSION,
            true
        );

        $localize_data = [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('flavor_re_nonce'),
        ];

        // Pasar los pasos del seeder solo en la pantalla de herramientas
        if ($screen->id === 'flavor-re_page_flavor-re-tools') {
            $localize_data['seedSteps'] = Seed\Seeder::getSteps();
        }

        wp_localize_script('flavor-re-admin', 'flavorRE', $localize_data);

        // Media uploader para galería y logo
        if (in_array($screen->post_type, ['property', 'flavor_agent'], true)
            || str_contains($screen->id, 'flavor-re')) {
            wp_enqueue_media();
        }
    }
}
