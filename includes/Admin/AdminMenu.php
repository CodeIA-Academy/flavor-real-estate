<?php
/**
 * Menú de administración del plugin.
 *
 * @package Flavor\RealEstate\Admin
 */

namespace Flavor\RealEstate\Admin;

defined('ABSPATH') || exit;

class AdminMenu
{
    private array $settings_tabs = [];

    public function __construct()
    {
        $this->settings_tabs = [
            'general'  => new SettingsGeneral(),
            'social'   => new SettingsSocial(),
            'config'   => new SettingsConfig(),
            'schedule' => new SettingsSchedule(),
        ];
    }

    public function register(): void
    {
        // Menú principal
        add_menu_page(
            __('Flavor RE', 'flavor-real-estate'),
            __('Flavor RE', 'flavor-real-estate'),
            'manage_options',
            'flavor-re',
            [$this, 'renderDashboard'],
            'dashicons-admin-multisite',
            30
        );

        // Subpágina: Dashboard (misma que la principal)
        add_submenu_page(
            'flavor-re',
            __('Dashboard', 'flavor-real-estate'),
            __('Dashboard', 'flavor-real-estate'),
            'manage_options',
            'flavor-re',
            [$this, 'renderDashboard']
        );

        // Subpágina: Ajustes
        add_submenu_page(
            'flavor-re',
            __('Ajustes', 'flavor-real-estate'),
            __('Ajustes', 'flavor-real-estate'),
            'manage_options',
            'flavor-re-settings',
            [$this, 'renderSettings']
        );

        // Subpágina: Herramientas
        add_submenu_page(
            'flavor-re',
            __('Herramientas', 'flavor-real-estate'),
            __('Herramientas', 'flavor-real-estate'),
            'manage_options',
            'flavor-re-tools',
            [$this, 'renderTools']
        );
    }

    public function registerSettings(): void
    {
        foreach ($this->settings_tabs as $tab) {
            $tab->register();
        }
    }

    public function renderDashboard(): void
    {
        $properties_count = wp_count_posts('property');
        $agents_count = wp_count_posts('flavor_agent');
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Flavor Real Estate', 'flavor-real-estate'); ?></h1>
            <p class="description"><?php esc_html_e('Panel de control de tu inmobiliaria.', 'flavor-real-estate'); ?></p>

            <div class="flavor-re-dashboard">
                <div class="flavor-re-dashboard__cards">
                    <div class="flavor-re-card">
                        <h3><?php esc_html_e('Propiedades', 'flavor-real-estate'); ?></h3>
                        <span class="flavor-re-card__number"><?php echo absint($properties_count->publish ?? 0); ?></span>
                        <a href="<?php echo esc_url(admin_url('edit.php?post_type=property')); ?>">
                            <?php esc_html_e('Ver todas', 'flavor-real-estate'); ?> &rarr;
                        </a>
                    </div>
                    <div class="flavor-re-card">
                        <h3><?php esc_html_e('Agentes', 'flavor-real-estate'); ?></h3>
                        <span class="flavor-re-card__number"><?php echo absint($agents_count->publish ?? 0); ?></span>
                        <a href="<?php echo esc_url(admin_url('edit.php?post_type=flavor_agent')); ?>">
                            <?php esc_html_e('Ver todos', 'flavor-real-estate'); ?> &rarr;
                        </a>
                    </div>
                </div>

                <div class="flavor-re-dashboard__links">
                    <h3><?php esc_html_e('Accesos rápidos', 'flavor-real-estate'); ?></h3>
                    <ul>
                        <li><a href="<?php echo esc_url(admin_url('post-new.php?post_type=property')); ?>"><?php esc_html_e('Añadir propiedad', 'flavor-real-estate'); ?></a></li>
                        <li><a href="<?php echo esc_url(admin_url('post-new.php?post_type=flavor_agent')); ?>"><?php esc_html_e('Añadir agente', 'flavor-real-estate'); ?></a></li>
                        <li><a href="<?php echo esc_url(admin_url('admin.php?page=flavor-re-settings')); ?>"><?php esc_html_e('Ajustes', 'flavor-real-estate'); ?></a></li>
                        <li><a href="<?php echo esc_url(admin_url('admin.php?page=flavor-re-tools')); ?>"><?php esc_html_e('Herramientas', 'flavor-real-estate'); ?></a></li>
                    </ul>
                </div>
            </div>
        </div>
        <?php
    }

    public function renderSettings(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $current_tab = sanitize_text_field($_GET['tab'] ?? 'general');
        $tabs = [
            'general'  => __('General', 'flavor-real-estate'),
            'social'   => __('Redes Sociales', 'flavor-real-estate'),
            'config'   => __('Configuración', 'flavor-real-estate'),
            'schedule' => __('Horarios', 'flavor-real-estate'),
        ];

        if (!array_key_exists($current_tab, $tabs)) {
            $current_tab = 'general';
        }
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Ajustes de Flavor RE', 'flavor-real-estate'); ?></h1>

            <nav class="nav-tab-wrapper">
                <?php foreach ($tabs as $tab_key => $tab_label) : ?>
                    <a href="<?php echo esc_url(admin_url('admin.php?page=flavor-re-settings&tab=' . $tab_key)); ?>"
                       class="nav-tab <?php echo $current_tab === $tab_key ? 'nav-tab-active' : ''; ?>">
                        <?php echo esc_html($tab_label); ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <form method="post" action="options.php" enctype="multipart/form-data">
                <?php
                $settings_tab = $this->settings_tabs[$current_tab] ?? null;
                if ($settings_tab) {
                    settings_fields($settings_tab->getOptionGroup());
                    do_settings_sections($settings_tab->getPageSlug());
                }
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function renderTools(): void
    {
        if (!current_user_can('manage_options')) {
            return;
        }

        $seeder = new \Flavor\RealEstate\Seed\Seeder();
        $has_option = $seeder->isSeeded();
        // Detectar datos reales aunque la opción no esté marcada
        $has_seed_posts = (bool) get_posts([
            'post_type'      => ['property', 'flavor_agent'],
            'posts_per_page' => 1,
            'post_status'    => 'any',
            'meta_key'       => '_flavor_re_seed',
            'meta_value'     => '1',
            'fields'         => 'ids',
        ]);
        $has_data = $has_option || $has_seed_posts;
        $has_unsplash_key = !empty(get_option('flavor_re_unsplash_key', ''));
        ?>
        <div class="wrap">
            <h1><?php esc_html_e('Herramientas', 'flavor-real-estate'); ?></h1>

            <div class="flavor-re-tools">
                <div class="flavor-re-tools__section">
                    <h2><?php esc_html_e('Datos de prueba', 'flavor-real-estate'); ?></h2>
                    <p class="description">
                        <?php esc_html_e('Genera o elimina datos de prueba (8 agentes y 50 propiedades con datos realistas e imágenes de Unsplash).', 'flavor-real-estate'); ?>
                    </p>

                    <?php if (!$has_unsplash_key) : ?>
                        <div class="notice notice-warning inline" style="margin: 12px 0;">
                            <p>
                                <?php
                                printf(
                                    esc_html__('No hay Unsplash Access Key configurada. Las propiedades se crearán sin imágenes. %sConfigurar ahora%s', 'flavor-real-estate'),
                                    '<a href="' . esc_url(admin_url('admin.php?page=flavor-re-settings&tab=config')) . '">',
                                    '</a>'
                                );
                                ?>
                            </p>
                        </div>
                    <?php endif; ?>

                    <div id="flavor-re-seed-actions">
                        <?php if ($has_data) : ?>
                            <p class="flavor-re-tools__status flavor-re-tools__status--active">
                                <?php esc_html_e('Los datos de prueba están activos.', 'flavor-real-estate'); ?>
                            </p>
                            <button type="button" id="flavor-re-clean-seed" class="button button-secondary">
                                <?php esc_html_e('Eliminar datos de prueba', 'flavor-real-estate'); ?>
                            </button>
                        <?php else : ?>
                            <p class="flavor-re-tools__status">
                                <?php esc_html_e('No hay datos de prueba generados.', 'flavor-real-estate'); ?>
                            </p>
                            <button type="button" id="flavor-re-run-seed" class="button button-primary">
                                <?php esc_html_e('Generar datos de prueba', 'flavor-real-estate'); ?>
                            </button>
                        <?php endif; ?>
                    </div>

                    <div id="flavor-re-seed-panel" style="display:none;">
                        <div class="flavor-re-progress">
                            <div class="flavor-re-progress__header">
                                <span id="flavor-re-progress-status"><?php esc_html_e('Iniciando...', 'flavor-real-estate'); ?></span>
                                <span id="flavor-re-progress-percent">0%</span>
                            </div>
                            <div class="flavor-re-progress__bar">
                                <div id="flavor-re-progress-bar-fill"></div>
                            </div>
                        </div>

                        <div class="flavor-re-seed-panel__layout">
                            <div class="flavor-re-seed-panel__steps">
                                <ul id="flavor-re-step-list"></ul>
                            </div>
                            <div class="flavor-re-seed-panel__log">
                                <div id="flavor-re-seed-log"></div>
                            </div>
                        </div>

                        <div id="flavor-re-seed-retry" style="display:none;">
                            <button type="button" class="button button-secondary">
                                <?php esc_html_e('Reintentar desde este paso', 'flavor-real-estate'); ?>
                            </button>
                        </div>

                        <div id="flavor-re-seed-complete" style="display:none;">
                            <span class="flavor-re-seed-complete__icon">&#9989;</span>
                            <span class="flavor-re-seed-complete__text"></span>
                            <button type="button" class="button button-primary">
                                <?php esc_html_e('Recargar página', 'flavor-real-estate'); ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    }
}
