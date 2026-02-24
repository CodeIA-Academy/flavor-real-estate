<?php
/**
 * Pestaña de Ajustes: Redes Sociales.
 *
 * @package Flavor\RealEstate\Admin
 */

namespace Flavor\RealEstate\Admin;

defined('ABSPATH') || exit;

class SettingsSocial
{
    private const OPTION_GROUP = 'flavor_re_social_group';
    private const PAGE_SLUG    = 'flavor_re_social';
    private const SECTION      = 'flavor_re_social_section';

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
            __('Redes Sociales', 'flavor-real-estate'),
            function () {
                echo '<p>' . esc_html__('URLs de las redes sociales de la inmobiliaria.', 'flavor-real-estate') . '</p>';
            },
            self::PAGE_SLUG
        );

        $fields = $this->getFields();

        foreach ($fields as $key => $config) {
            register_setting(self::OPTION_GROUP, $key, [
                'type'              => 'string',
                'sanitize_callback' => $config['sanitize'] ?? 'esc_url_raw',
                'default'           => '',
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
        $value = get_option($key, '');
        $type = $config['type'] ?? 'url';

        printf(
            '<input type="%s" id="%s" name="%s" value="%s" class="regular-text" placeholder="%s">',
            esc_attr($type),
            esc_attr($key),
            esc_attr($key),
            esc_attr($value),
            esc_attr($config['placeholder'] ?? '')
        );
    }

    private function getFields(): array
    {
        return [
            'flavor_re_social_facebook' => [
                'label'       => __('Facebook', 'flavor-real-estate'),
                'type'        => 'url',
                'placeholder' => 'https://facebook.com/tu-inmobiliaria',
            ],
            'flavor_re_social_instagram' => [
                'label'       => __('Instagram', 'flavor-real-estate'),
                'type'        => 'url',
                'placeholder' => 'https://instagram.com/tu-inmobiliaria',
            ],
            'flavor_re_social_linkedin' => [
                'label'       => __('LinkedIn', 'flavor-real-estate'),
                'type'        => 'url',
                'placeholder' => 'https://linkedin.com/company/tu-inmobiliaria',
            ],
            'flavor_re_social_twitter' => [
                'label'       => __('Twitter / X', 'flavor-real-estate'),
                'type'        => 'url',
                'placeholder' => 'https://x.com/tu-inmobiliaria',
            ],
            'flavor_re_social_youtube' => [
                'label'       => __('YouTube', 'flavor-real-estate'),
                'type'        => 'url',
                'placeholder' => 'https://youtube.com/@tu-inmobiliaria',
            ],
            'flavor_re_social_whatsapp' => [
                'label'       => __('WhatsApp', 'flavor-real-estate'),
                'type'        => 'tel',
                'placeholder' => '+34600000000',
                'sanitize'    => 'sanitize_text_field',
            ],
        ];
    }
}
