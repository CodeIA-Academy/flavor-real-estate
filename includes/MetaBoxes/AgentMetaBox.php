<?php
/**
 * Meta Box para el CPT Agent.
 *
 * @package Flavor\RealEstate\MetaBoxes
 */

namespace Flavor\RealEstate\MetaBoxes;

defined('ABSPATH') || exit;

class AgentMetaBox
{
    private const NONCE_ACTION = 'flavor_re_agent_meta';
    private const NONCE_FIELD  = '_flavor_re_agent_nonce';

    public function register(): void
    {
        add_meta_box(
            'flavor_re_agent_details',
            __('Detalles del Agente', 'flavor-real-estate'),
            [$this, 'render'],
            'flavor_agent',
            'normal',
            'high'
        );
    }

    public function render(\WP_Post $post): void
    {
        wp_nonce_field(self::NONCE_ACTION, self::NONCE_FIELD);
        include FLAVOR_RE_PATH . 'admin/views/meta-box-agent.php';
    }

    public function save(int $post_id, \WP_Post $post): void
    {
        if (!$this->canSave($post_id)) {
            return;
        }

        $fields = $this->getFields();

        foreach ($fields as $key => $config) {
            $value = $_POST[$key] ?? '';
            $sanitized = $this->sanitizeField($value, $config['type']);
            update_post_meta($post_id, $key, $sanitized);
        }
    }

    private function canSave(int $post_id): bool
    {
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
            return false;
        }
        if (!isset($_POST[self::NONCE_FIELD])) {
            return false;
        }
        if (!wp_verify_nonce($_POST[self::NONCE_FIELD], self::NONCE_ACTION)) {
            return false;
        }
        if (!current_user_can('edit_post', $post_id)) {
            return false;
        }
        return true;
    }

    private function sanitizeField(mixed $value, string $type): mixed
    {
        return match ($type) {
            'number' => is_numeric($value) ? (int) $value : '',
            'url'    => esc_url_raw($value),
            'email'  => sanitize_email($value),
            'tel'    => sanitize_text_field($value),
            default  => sanitize_text_field($value),
        };
    }

    /**
     * Devuelve la definición de todos los campos meta de Agent.
     */
    public function getFields(): array
    {
        return [
            '_agent_phone' => [
                'label' => __('Teléfono', 'flavor-real-estate'),
                'type'  => 'tel',
                'group' => 'contact',
            ],
            '_agent_phone_secondary' => [
                'label' => __('Teléfono secundario', 'flavor-real-estate'),
                'type'  => 'tel',
                'group' => 'contact',
            ],
            '_agent_email' => [
                'label' => __('Email', 'flavor-real-estate'),
                'type'  => 'email',
                'group' => 'contact',
            ],
            '_agent_license' => [
                'label' => __('Número de licencia', 'flavor-real-estate'),
                'type'  => 'text',
                'group' => 'professional',
            ],
            '_agent_experience_years' => [
                'label' => __('Años de experiencia', 'flavor-real-estate'),
                'type'  => 'number',
                'group' => 'professional',
            ],
            '_agent_languages' => [
                'label'       => __('Idiomas', 'flavor-real-estate'),
                'type'        => 'text',
                'group'       => 'professional',
                'placeholder' => __('Ej: Español, Inglés, Francés', 'flavor-real-estate'),
            ],
            '_agent_position' => [
                'label'       => __('Cargo', 'flavor-real-estate'),
                'type'        => 'text',
                'group'       => 'professional',
                'placeholder' => __('Ej: Director Comercial', 'flavor-real-estate'),
            ],
            '_agent_facebook' => [
                'label' => __('Facebook', 'flavor-real-estate'),
                'type'  => 'url',
                'group' => 'social',
            ],
            '_agent_instagram' => [
                'label' => __('Instagram', 'flavor-real-estate'),
                'type'  => 'url',
                'group' => 'social',
            ],
            '_agent_linkedin' => [
                'label' => __('LinkedIn', 'flavor-real-estate'),
                'type'  => 'url',
                'group' => 'social',
            ],
            '_agent_twitter' => [
                'label' => __('Twitter / X', 'flavor-real-estate'),
                'type'  => 'url',
                'group' => 'social',
            ],
            '_agent_whatsapp' => [
                'label'       => __('WhatsApp', 'flavor-real-estate'),
                'type'        => 'tel',
                'group'       => 'social',
                'placeholder' => __('Ej: +34600000000', 'flavor-real-estate'),
            ],
        ];
    }
}
