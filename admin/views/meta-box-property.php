<?php
/**
 * Vista del Meta Box de Property.
 *
 * @package Flavor\RealEstate
 * @var WP_Post $post
 */

use Flavor\RealEstate\MetaBoxes\PropertyMetaBox;
use Flavor\RealEstate\Helpers\Helpers;

defined('ABSPATH') || exit;

$metaBox = new PropertyMetaBox();
$fields = $metaBox->getFields();

$groups = [
    'price'      => __('Precio', 'flavor-real-estate'),
    'dimensions' => __('Dimensiones', 'flavor-real-estate'),
    'location'   => __('Ubicación', 'flavor-real-estate'),
    'reference'  => __('Referencias', 'flavor-real-estate'),
    'status'     => __('Estado', 'flavor-real-estate'),
    'media'      => __('Multimedia', 'flavor-real-estate'),
    'agent'      => __('Agente', 'flavor-real-estate'),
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

                    // Resolver opciones de agentes dinámicamente
                    $options = [];
                    if ($input_type === 'select') {
                        $options = ($config['options'] ?? '') === '__agents__'
                            ? Helpers::getAgentsForSelect()
                            : ($config['options'] ?? []);
                    }
                    ?>
                    <div class="flavor-re-metabox__field flavor-re-metabox__field--<?php echo esc_attr($input_type); ?>">
                        <label for="<?php echo esc_attr($key); ?>">
                            <?php echo esc_html($config['label']); ?>
                        </label>

                        <?php if ($input_type === 'select') : ?>
                            <select id="<?php echo esc_attr($key); ?>" name="<?php echo esc_attr($key); ?>">
                                <?php foreach ($options as $opt_value => $opt_label) : ?>
                                    <option value="<?php echo esc_attr($opt_value); ?>"
                                        <?php selected($value, $opt_value); ?>>
                                        <?php echo esc_html($opt_label); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>

                        <?php elseif ($input_type === 'gallery') : ?>
                            <div class="flavor-re-gallery" id="<?php echo esc_attr($key); ?>-wrapper">
                                <div class="flavor-re-gallery__preview">
                                    <?php
                                    $gallery_ids = is_array($value) ? $value : [];
                                    foreach ($gallery_ids as $img_id) :
                                        $img_url = wp_get_attachment_image_url($img_id, 'thumbnail');
                                        if ($img_url) :
                                            ?>
                                            <div class="flavor-re-gallery__item" data-id="<?php echo absint($img_id); ?>">
                                                <img src="<?php echo esc_url($img_url); ?>" alt="">
                                                <button type="button" class="flavor-re-gallery__remove">&times;</button>
                                                <input type="hidden" name="<?php echo esc_attr($key); ?>[]" value="<?php echo absint($img_id); ?>">
                                            </div>
                                        <?php endif;
                                    endforeach; ?>
                                </div>
                                <button type="button" class="button flavor-re-gallery__add" data-field="<?php echo esc_attr($key); ?>">
                                    <?php esc_html_e('Añadir imágenes', 'flavor-real-estate'); ?>
                                </button>
                            </div>

                        <?php elseif ($input_type === 'file') : ?>
                            <div class="flavor-re-file">
                                <?php
                                $file_url = $value ? wp_get_attachment_url($value) : '';
                                ?>
                                <input type="hidden" id="<?php echo esc_attr($key); ?>"
                                       name="<?php echo esc_attr($key); ?>"
                                       value="<?php echo absint($value); ?>">
                                <span class="flavor-re-file__name">
                                    <?php echo $file_url ? esc_html(basename($file_url)) : ''; ?>
                                </span>
                                <button type="button" class="button flavor-re-file__select" data-field="<?php echo esc_attr($key); ?>">
                                    <?php esc_html_e('Seleccionar archivo', 'flavor-real-estate'); ?>
                                </button>
                                <button type="button" class="button flavor-re-file__remove" data-field="<?php echo esc_attr($key); ?>"
                                    <?php echo !$value ? 'style="display:none"' : ''; ?>>
                                    <?php esc_html_e('Eliminar', 'flavor-real-estate'); ?>
                                </button>
                            </div>

                        <?php else : ?>
                            <input type="<?php echo esc_attr($input_type === 'number' ? 'number' : ($input_type === 'url' ? 'url' : 'text')); ?>"
                                   id="<?php echo esc_attr($key); ?>"
                                   name="<?php echo esc_attr($key); ?>"
                                   value="<?php echo esc_attr($value); ?>"
                                   placeholder="<?php echo esc_attr($placeholder); ?>"
                                   <?php echo isset($config['step']) ? 'step="' . esc_attr($config['step']) . '"' : ''; ?>
                                   class="widefat">
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>
