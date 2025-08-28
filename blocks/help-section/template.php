<?php
/**
 * Help Section Block Template.
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during backend preview render.
 * @param   int $post_id The post ID the block is rendering content from.
 * @param   array $context The context provided to the block by the post or its parent block.
 */

// Create id attribute allowing for custom "anchor" value.
$id = 'help-section-' . $block['id'];
if( !empty($block['anchor']) ) {
    $id = $block['anchor'];
}

// Create class attribute allowing for custom "className" and "align" values.
$className = 'help-section';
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
$heading = get_field('heading');
$button_text = get_field('button_text');
$button_url = get_field('button_url');
$help_cards = get_field('help_cards');

// Build a valid id attribute
$id = esc_attr($id);
$className = esc_attr($className);
?>

<div id="<?php echo $id; ?>" class="<?php echo $className; ?>">
    <div class="help-section-container">
        <!-- Left Section: Heading and Button -->
        <div class="help-section-left">
            <?php if ($heading): ?>
                <h2 class="help-heading"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            
            <?php if ($button_text && $button_url): ?>
                <a href="<?php echo esc_url($button_url); ?>" class="help-cta-button">
                    <?php echo esc_html($button_text); ?>
                </a>
            <?php endif; ?>
        </div>

        <!-- Right Section: Help Cards -->
        <div class="help-section-right">
            <?php if ($help_cards && is_array($help_cards)): ?>
                <div class="help-cards">
                    <?php foreach ($help_cards as $card): ?>
                        <div class="help-card">
                            <div class="help-card-content">
                                <?php if ($card['card_image']): ?>
                                    <div class="help-card-image">
                                        <img src="<?php echo esc_url($card['card_image']['url']); ?>" 
                                             alt="<?php echo esc_attr($card['card_image']['alt']); ?>">
                                    </div>
                                <?php else: ?>
                                    <div class="help-card-icon">
                                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none">
                                            <circle cx="20" cy="20" r="20" fill="#4A5568"/>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                                
                                <div class="help-card-text">
                                    <?php if ($card['card_title']): ?>
                                        <h3 class="help-card-title"><?php echo esc_html($card['card_title']); ?></h3>
                                    <?php endif; ?>
                                    
                                    <?php if ($card['card_description']): ?>
                                        <p class="help-card-description"><?php echo esc_html($card['card_description']); ?></p>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <?php if ($card['card_link']): ?>
                                <a href="<?php echo esc_url($card['card_link']); ?>" class="help-card-link">
                                    <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                        <path d="M6 12L10 8L6 4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            
            <?php if ($is_preview && (!$help_cards || empty($help_cards))): ?>
                <div class="help-placeholder">
                    <p><?php esc_html_e('Add help cards using the block settings panel.', 'shahacfblocks'); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
