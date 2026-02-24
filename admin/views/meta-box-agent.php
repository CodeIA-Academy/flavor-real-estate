<?php
/**
 * Vista del Meta Box de Agent.
 *
 * @package Flavor\RealEstate
 * @var WP_Post $post
 */

use Flavor\RealEstate\MetaBoxes\AgentMetaBox;

defined('ABSPATH') || exit;

$metaBox = new AgentMetaBox();
$fields = $metaBox->getFields();

$groups = [
    'contact'      => __('Contacto', 'flavor-real-estate'),
    'professional' => __('Información Profesional', 'flavor-real-estate'),
    'social'       => __('Redes Sociales', 'flavor-real-estate'),
];
?>
<div class="flavor-re-metabox">
    <?php foreach ($groups as $group_key => $group_label) : ?>
        <div class="flavor-re-metabox__group">
            <h4 class="flavor-re-metabox__group-title"><?php echo esc_html($group_label); ?></h4>
            <div class="flavor-re-metabox__fields">
                <?php
                foreach ($fields as $key => $config) :
                    if ($config['group'] !== $group_key) {
                        continue;
                    }
                    $value = get_post_meta($post->ID, $key, true);
                    $input_type = $config['type'];
                    $placeholder = $config['placeholder'] ?? '';

                    $html_type = match ($input_type) {
                        'tel'    => 'tel',
                        'email'  => 'email',
                        'url'    => 'url',
                        'number' => 'number',
                        default  => 'text',
                    };
                    ?>
                    <div class="flavor-re-metabox__field">
                        <label for="<?php echo esc_attr($key); ?>">
                            <?php echo esc_html($config['label']); ?>
                        </label>
                        <input type="<?php echo esc_attr($html_type); ?>"
                               id="<?php echo esc_attr($key); ?>"
                               name="<?php echo esc_attr($key); ?>"
                               value="<?php echo esc_attr($value); ?>"
                               placeholder="<?php echo esc_attr($placeholder); ?>"
                               class="widefat">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
