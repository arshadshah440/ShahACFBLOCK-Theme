<?php
/**
 * Hero Section Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during backend preview render.
 * @param   int $post_id The post ID the block is rendering content from.
 * @param   array $context The context provided to the block by the post or its parent block.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'hero-section-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'hero-section';
if( !empty($block['className']) ) {
    $className .= ' ' . $block['className'];
}
if( !empty($block['align']) ) {
    $className .= ' align' . $block['align'];
}

// Add editor-specific class for preview styling
if (isset($is_preview) && $is_preview) {
    $className .= ' editor-preview';
}

// Load values and assign defaults.
$background_image = get_field('background_image');
$heading = get_field('heading');
$heading_tag = get_field('heading_tag') ?: 'h1'; // Default to h1 if not set
$sub_heading = get_field('sub_heading');
$description = get_field('description');
$button_text = get_field('button_text');
$button_url = get_field('button_url');

// Build a valid id attribute
$id = esc_attr($id);
$className = esc_attr($className);
?>

<div id="<?php echo $id; ?>" class="<?php echo $className; ?>">
    <?php if ($background_image): ?>
        <div class="hero-background">
            <img src="<?php echo esc_url($background_image['url']); ?>" 
                 alt="<?php echo esc_attr($background_image['alt']); ?>" 
                 class="hero-bg-image">
        </div>
    <?php endif; ?>
    
    <div class="hero-content">
        <div class="hero-content-inner">
            <?php if ($sub_heading): ?>
                <h3 class="hero-sub-heading"><?php echo esc_html($sub_heading); ?></h3>
            <?php endif; ?>
            
            <?php if ($heading): ?>
                <<?php echo esc_attr($heading_tag); ?> class="hero-heading"><?php echo esc_html($heading); ?></<?php echo esc_attr($heading_tag); ?>>
            <?php endif; ?>
            
            <?php if ($description): ?>
                <div class="hero-description">
                    <?php echo wp_kses_post($description); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($button_text && $button_url): ?>
                <div class="hero-button">
                    <a href="<?php echo esc_url($button_url); ?>" class="hero-btn">
                        <?php echo esc_html($button_text); ?>
                    </a>
                </div>
            <?php endif; ?>
            
            <?php if (isset($is_preview) && $is_preview && !$heading && !$sub_heading && !$description && !$button_text): ?>
                <div class="hero-placeholder">
                    <p><?php esc_html_e('Configure your hero section using the block settings panel.', 'shahacfblocks'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
