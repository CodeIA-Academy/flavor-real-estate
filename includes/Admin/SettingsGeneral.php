<?php
/**
 * Pestaña de Ajustes: General.
 *
 * @package Flavor\RealEstate\Admin
 */

namespace Flavor\RealEstate\Admin;

defined('ABSPATH') || exit;

class SettingsGeneral
{
    private const OPTION_GROUP = 'flavor_re_general_group';
    private const PAGE_SLUG    = 'flavor_re_general';
    private const SECTION      = 'flavor_re_general_section';

    public function getOptionGroup(): string
    {
        return self::OPTION_GROUP;
    }

    public function getPageSlug(): string
    {
        return self::PAGE_SLUG;
    }

    public function register(): void
    {
        add_settings_section(
            self::SECTION,
            __('Datos de la Empresa', 'flavor-real-estate'),
            function () {
                echo '<p>' . esc_html__('Información general de la inmobiliaria.', 'flavor-real-estate') . '</p>';
            },
            self::PAGE_SLUG
        );

        $fields = $this->getFields();

        foreach ($fields as $key => $config) {
            register_setting(self::OPTION_GROUP, $key, [
                'type'              => $config['setting_type'] ?? 'string',
                'sanitize_callback' => $config['sanitize'] ?? 'sanitize_text_field',
                'default'           => $config['default'] ?? '',
            ]);

            add_settings_field(
                $key,
                $config['label'],
                [$this, 'renderField'],
                self::PAGE_SLUG,
                self::SECTION,
                ['key' => $key, 'config' => $config]
            );
        }
    }

    public function renderField(array $args): void
    {
        $key = $args['key'];
        $config = $args['config'];
        $value = get_option($key, $config['default'] ?? '');
        $type = $config['type'] ?? 'text';

        if ($type === 'textarea') {
            printf(
                '<textarea id="%s" name="%s" class="large-text" rows="4">%s</textarea>',
                esc_attr($key),
                esc_attr($key),
                esc_textarea($value)
            );
        } elseif ($type === 'media') {
            $img_url = $value ? wp_get_attachment_image_url($value, 'thumbnail') : '';
            ?>
            <div class="flavor-re-media-field">
                <input type="hidden" id="<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($key); ?>" value="<?php echo absint($value); ?>">
                <?php if ($img_url) : ?>
                    <img src="<?php echo esc_url($img_url); ?>" class="flavor-re-media-preview" style="max-width:150px;display:block;margin-bottom:8px;">
                <?php endif; ?>
                <button type="button" class="button flavor-re-media-select" data-field="<?php echo esc_attr($key); ?>">
                    <?php esc_html_e('Seleccionar imagen', 'flavor-real-estate'); ?>
                </button>
                <button type="button" class="button flavor-re-media-remove" data-field="<?php echo esc_attr($key); ?>"
                    <?php echo !$value ? 'style="display:none"' : ''; ?>>
                    <?php esc_html_e('Eliminar', 'flavor-real-estate'); ?>
                </button>
            </div>
            <?php
        } else {
            printf(
                '<input type="%s" id="%s" name="%s" value="%s" class="regular-text" placeholder="%s">',
                esc_attr($type),
                esc_attr($key),
                esc_attr($key),
                esc_attr($value),
                esc_attr($config['placeholder'] ?? '')
            );
        }

        if (!empty($config['description'])) {
            printf('<p class="description">%s</p>', esc_html($config['description']));
        }
    }

    private function getFields(): array
    {
        return [
            'flavor_re_company_name' => [
                'label'   => __('Nombre de la empresa', 'flavor-real-estate'),
                'type'    => 'text',
                'default' => '',
            ],
            'flavor_re_company_description' => [
                'label'    => __('Descripción', 'flavor-real-estate'),
                'type'     => 'textarea',
                'default'  => '',
                'sanitize' => 'sanitize_textarea_field',
            ],
            'flavor_re_company_logo' => [
                'label'        => __('Logo', 'flavor-real-estate'),
                'type'         => 'media',
                'default'      => '',
                'setting_type' => 'integer',
                'sanitize'     => 'absint',
            ],
            'flavor_re_company_phone' => [
                'label'       => __('Teléfono', 'flavor-real-estate'),
                'type'        => 'tel',
                'default'     => '',
                'placeholder' => '+34 900 000 000',
            ],
            'flavor_re_company_email' => [
                'label'    => __('Email de contacto', 'flavor-real-estate'),
                'type'     => 'email',
                'default'  => '',
                'sanitize' => 'sanitize_email',
            ],
            'flavor_re_company_address' => [
                'label'   => __('Dirección', 'flavor-real-estate'),
                'type'    => 'text',
                'default' => '',
            ],
            'flavor_re_company_city' => [
                'label'   => __('Ciudad', 'flavor-real-estate'),
                'type'    => 'text',
                'default' => '',
            ],
            'flavor_re_company_postal_code' => [
                'label'   => __('Código postal', 'flavor-real-estate'),
                'type'    => 'text',
                'default' => '',
            ],
            'flavor_re_company_country' => [
                'label'   => __('País', 'flavor-real-estate'),
                'type'    => 'text',
                'default' => 'España',
            ],
            'flavor_re_company_cif' => [
                'label'   => __('CIF/NIF', 'flavor-real-estate'),
                'type'    => 'text',
                'default' => '',
            ],
            'flavor_re_company_license' => [
                'label'       => __('Licencia inmobiliaria', 'flavor-real-estate'),
                'type'        => 'text',
                'default'     => '',
                'description' => __('Número de registro oficial de la inmobiliaria.', 'flavor-real-estate'),
            ],
        ];
    }
}
