<?php
/**
 * ACF Blocks Configuration
 *
 * @package shahacfblocks
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Register ACF Blocks
 */
function shahacfblocks_register_acf_blocks() {
    // Check if ACF is active
    if ( ! function_exists( 'acf_register_block_type' ) ) {
        return;
    }

    // Register Hero Section Block
    acf_register_block_type(
        array(
            'name'            => 'hero-section',
            'title'           => __( 'Hero Section', 'shahacfblocks' ),
            'description'     => __( 'A custom hero section block with background image, heading, sub-heading, description and button.', 'shahacfblocks' ),
            'render_template' => 'blocks/hero-section/template.php',
            'render_callback' => 'shahacfblocks_render_hero_section_block',
            'category'        => 'formatting',
            'icon'            => 'align-wide',
            'keywords'        => array( 'hero', 'section', 'banner', 'heading' ),
            'supports'        => array(
                'align' => true,
                'mode'  => false,
                'jsx'   => true,
            ),
            'example'         => array(
                'attributes' => array(
                    'mode' => 'preview',
                    'data' => array(
                        'heading'      => 'Welcome to Our Site',
                        'sub_heading'  => 'Discover Amazing Things',
                        'description'  => 'This is a sample hero section with all the features you requested.',
                        'button_text'  => 'Learn More',
                        'button_url'   => '#',
                    ),
                ),
            ),
        )
    );

    // Register Help Section Block
    acf_register_block_type(
        array(
            'name'            => 'help-section',
            'title'           => __( 'Help Section', 'shahacfblocks' ),
            'description'     => __( 'A section with heading, call-to-action button, and interactive cards for ways to help.', 'shahacfblocks' ),
            'render_template' => 'blocks/help-section/template.php',
            'render_callback' => 'shahacfblocks_render_help_section_block',
            'category'        => 'formatting',
            'icon'            => 'heart',
            'keywords'        => array( 'help', 'donate', 'volunteer', 'cards', 'call-to-action' ),
            'supports'        => array(
                'align' => true,
                'mode'  => false,
                'jsx'   => true,
            ),
            'example'         => array(
                'attributes' => array(
                    'mode' => 'preview',
                    'data' => array(
                        'heading'      => 'How You Can Help',
                        'button_text'  => 'See All Ways to Help',
                        'button_url'   => '#',
                    ),
                ),
            ),
        )
    );
}

/**
 * Render callback for Hero Section Block
 */
function shahacfblocks_render_hero_section_block($block, $content = '', $is_preview = false, $post_id = 0, $context = array()) {
    // Include the template file with proper parameters
    include get_template_directory() . '/blocks/hero-section/template.php';
}

/**
 * Render callback for Help Section Block
 */
function shahacfblocks_render_help_section_block($block, $content = '', $is_preview = false, $post_id = 0, $context = array()) {
    // Include the template file with proper parameters
    include get_template_directory() . '/blocks/help-section/template.php';
}
add_action( 'acf/init', 'shahacfblocks_register_acf_blocks' );

/**
 * Register ACF Fields for Hero Section Block
 */
function shahacfblocks_register_hero_section_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group(
        array(
            'key'                   => 'group_hero_section',
            'title'                 => 'Hero Section Fields',
            'fields'                => array(
                // Background Image Section
                array(
                    'key'               => 'field_hero_background_section',
                    'label'             => 'Background Image',
                    'name'              => 'background_section',
                    'type'              => 'accordion',
                    'instructions'      => '',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'open'              => 0,
                    'multi_expand'      => 0,
                    'endpoint'          => 0,
                ),
                array(
                    'key'               => 'field_hero_background_image',
                    'label'             => 'Background Image',
                    'name'              => 'background_image',
                    'type'              => 'image',
                    'instructions'      => 'Upload or select a background image for the hero section.',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'return_format'     => 'array',
                    'preview_size'      => 'medium',
                    'library'           => 'all',
                    'min_width'         => '',
                    'min_height'        => '',
                    'min_size'          => '',
                    'max_width'         => '',
                    'max_height'        => '',
                    'max_size'          => '',
                    'mime_types'        => '',
                ),
                // Heading Section
                array(
                    'key'               => 'field_hero_heading_section',
                    'label'             => 'Heading Settings',
                    'name'              => 'heading_section',
                    'type'              => 'accordion',
                    'instructions'      => '',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'open'              => 1,
                    'multi_expand'      => 0,
                    'endpoint'          => 0,
                ),
                array(
                    'key'               => 'field_hero_heading',
                    'label'             => 'Heading Text',
                    'name'              => 'heading',
                    'type'              => 'text',
                    'instructions'      => 'Enter the main heading for the hero section.',
                    'required'          => 1,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'default_value'     => '',
                    'placeholder'       => 'Enter your heading here...',
                    'prepend'           => '',
                    'append'            => '',
                    'maxlength'         => '',
                ),
                array(
                    'key'               => 'field_hero_heading_tag',
                    'label'             => 'Heading Tag',
                    'name'              => 'heading_tag',
                    'type'              => 'select',
                    'instructions'      => 'Select the HTML tag for the heading (affects SEO and document structure).',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'choices'           => array(
                        'h1' => 'H1 (Main heading)',
                        'h2' => 'H2 (Section heading)',
                        'h3' => 'H3 (Subsection heading)',
                        'h4' => 'H4 (Minor heading)',
                        'h5' => 'H5 (Small heading)',
                        'h6' => 'H6 (Smallest heading)',
                    ),
                    'default_value'     => 'h1',
                    'allow_null'        => 0,
                    'multiple'          => 0,
                    'ui'                => 0,
                    'return_format'     => 'value',
                    'ajax'              => 0,
                    'placeholder'       => '',
                ),
                // Sub Heading Section
                array(
                    'key'               => 'field_hero_sub_heading_section',
                    'label'             => 'Sub Heading',
                    'name'              => 'sub_heading_section',
                    'type'              => 'accordion',
                    'instructions'      => '',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'open'              => 0,
                    'multi_expand'      => 0,
                    'endpoint'          => 0,
                ),
                array(
                    'key'               => 'field_hero_sub_heading',
                    'label'             => 'Sub Heading Text',
                    'name'              => 'sub_heading',
                    'type'              => 'text',
                    'instructions'      => 'Enter a sub-heading (optional).',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'default_value'     => '',
                    'placeholder'       => 'Enter your sub-heading here...',
                    'prepend'           => '',
                    'append'            => '',
                    'maxlength'         => '',
                ),
                // Description Section
                array(
                    'key'               => 'field_hero_description_section',
                    'label'             => 'Description',
                    'name'              => 'description_section',
                    'type'              => 'accordion',
                    'instructions'      => '',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'open'              => 0,
                    'multi_expand'      => 0,
                    'endpoint'          => 0,
                ),
                array(
                    'key'               => 'field_hero_description',
                    'label'             => 'Description Text',
                    'name'              => 'description',
                    'type'              => 'textarea',
                    'instructions'      => 'Enter a description for the hero section.',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'default_value'     => '',
                    'placeholder'       => 'Enter your description here...',
                    'maxlength'         => '',
                    'rows'              => 4,
                    'new_lines'         => 'br',
                ),
                // Button Section
                array(
                    'key'               => 'field_hero_button_section',
                    'label'             => 'Call-to-Action Button',
                    'name'              => 'button_section',
                    'type'              => 'accordion',
                    'instructions'      => '',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'open'              => 0,
                    'multi_expand'      => 0,
                    'endpoint'          => 0,
                ),
                array(
                    'key'               => 'field_hero_button_text',
                    'label'             => 'Button Text',
                    'name'              => 'button_text',
                    'type'              => 'text',
                    'instructions'      => 'Enter the text for the call-to-action button.',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'default_value'     => '',
                    'placeholder'       => 'Learn More',
                    'prepend'           => '',
                    'append'            => '',
                    'maxlength'         => '',
                ),
                array(
                    'key'               => 'field_hero_button_url',
                    'label'             => 'Button URL',
                    'name'              => 'button_url',
                    'type'              => 'url',
                    'instructions'      => 'Enter the URL for the button link.',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'default_value'     => '',
                    'placeholder'       => 'https://example.com',
                ),
                // End accordion
                array(
                    'key'               => 'field_hero_end_accordion',
                    'label'             => '',
                    'name'              => 'end_accordion',
                    'type'              => 'accordion',
                    'instructions'      => '',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'open'              => 0,
                    'multi_expand'      => 0,
                    'endpoint'          => 1,
                ),
            ),
            'location'              => array(
                array(
                    array(
                        'param'    => 'block',
                        'operator' => '==',
                        'value'    => 'acf/hero-section',
                    ),
                ),
            ),
            'menu_order'            => 0,
            'position'              => 'normal',
            'style'                 => 'default',
            'label_placement'       => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen'        => '',
            'active'                => true,
            'description'           => '',
            'show_in_rest'          => 0,
        )
    );
}
add_action( 'acf/init', 'shahacfblocks_register_hero_section_fields' );

/**
 * Register ACF Fields for Help Section Block
 */
function shahacfblocks_register_help_section_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    acf_add_local_field_group(
        array(
            'key'                   => 'group_help_section',
            'title'                 => 'Help Section Fields',
            'fields'                => array(
                // Main Content Section
                array(
                    'key'               => 'field_help_main_section',
                    'label'             => 'Main Content',
                    'name'              => 'main_section',
                    'type'              => 'accordion',
                    'instructions'      => '',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'open'              => 1,
                    'multi_expand'      => 0,
                    'endpoint'          => 0,
                ),
                array(
                    'key'               => 'field_help_heading',
                    'label'             => 'Heading',
                    'name'              => 'heading',
                    'type'              => 'text',
                    'instructions'      => 'Enter the main heading for the help section.',
                    'required'          => 1,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'default_value'     => 'How You Can Help',
                    'placeholder'       => 'Enter your heading here...',
                    'prepend'           => '',
                    'append'            => '',
                    'maxlength'         => '',
                ),
                array(
                    'key'               => 'field_help_button_text',
                    'label'             => 'Button Text',
                    'name'              => 'button_text',
                    'type'              => 'text',
                    'instructions'      => 'Enter the text for the call-to-action button.',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '50',
                        'class' => '',
                        'id'    => '',
                    ),
                    'default_value'     => 'See All Ways to Help',
                    'placeholder'       => 'Enter button text...',
                    'prepend'           => '',
                    'append'            => '',
                    'maxlength'         => '',
                ),
                array(
                    'key'               => 'field_help_button_url',
                    'label'             => 'Button URL',
                    'name'              => 'button_url',
                    'type'              => 'url',
                    'instructions'      => 'Enter the URL for the button link.',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '50',
                        'class' => '',
                        'id'    => '',
                    ),
                    'default_value'     => '',
                    'placeholder'       => 'https://example.com',
                ),
                // Help Cards Section
                array(
                    'key'               => 'field_help_cards_section',
                    'label'             => 'Help Cards',
                    'name'              => 'cards_section',
                    'type'              => 'accordion',
                    'instructions'      => '',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'open'              => 0,
                    'multi_expand'      => 0,
                    'endpoint'          => 0,
                ),
                array(
                    'key'               => 'field_help_cards',
                    'label'             => 'Help Cards',
                    'name'              => 'help_cards',
                    'type'              => 'repeater',
                    'instructions'      => 'Add help cards for different ways to help.',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                                         'min'               => 0,
                     'max'               => 0,
                     'layout'            => 'block',
                     'button_label'      => 'Add Help Card',
                                         'sub_fields'        => array(
                         array(
                             'key'               => 'field_help_card_title',
                             'label'             => 'Card Title',
                             'name'              => 'card_title',
                             'type'              => 'text',
                             'instructions'      => 'Enter the title for this help card.',
                             'required'          => 1,
                             'conditional_logic' => 0,
                             'wrapper'           => array(
                                 'width' => '100',
                                 'class' => '',
                                 'id'    => '',
                             ),
                             'default_value'     => '',
                             'placeholder'       => 'e.g., Donate, Volunteer',
                             'prepend'           => '',
                             'append'            => '',
                             'maxlength'         => '',
                         ),
                         array(
                             'key'               => 'field_help_card_description',
                             'label'             => 'Card Description',
                             'name'              => 'card_description',
                             'type'              => 'text',
                             'instructions'      => 'Enter a brief description for this help card.',
                             'required'          => 0,
                             'conditional_logic' => 0,
                             'wrapper'           => array(
                                 'width' => '100',
                                 'class' => '',
                                 'id'    => '',
                             ),
                             'default_value'     => '',
                             'placeholder'       => 'e.g., Fuel critical services for local children.',
                             'prepend'           => '',
                             'append'            => '',
                             'maxlength'         => '',
                         ),
                         array(
                             'key'               => 'field_help_card_image',
                             'label'             => 'Card Image',
                             'name'              => 'card_image',
                             'type'              => 'image',
                             'instructions'      => 'Upload an image for this card (optional).',
                             'required'          => 0,
                             'conditional_logic' => 0,
                             'wrapper'           => array(
                                 'width' => '100',
                                 'class' => '',
                                 'id'    => '',
                             ),
                             'return_format'     => 'array',
                             'preview_size'      => 'thumbnail',
                             'library'           => 'all',
                             'min_width'         => '',
                             'min_height'        => '',
                             'min_size'          => '',
                             'max_width'         => '',
                             'max_height'        => '',
                             'max_size'          => '',
                             'mime_types'        => '',
                         ),
                         array(
                             'key'               => 'field_help_card_link',
                             'label'             => 'Card Link',
                             'name'              => 'card_link',
                             'type'              => 'url',
                             'instructions'      => 'Enter the URL for this card link.',
                             'required'          => 0,
                             'conditional_logic' => 0,
                             'wrapper'           => array(
                                 'width' => '100',
                                 'class' => '',
                                 'id'    => '',
                             ),
                             'default_value'     => '',
                             'placeholder'       => 'https://example.com',
                         ),
                     ),
                ),
                // End accordion
                array(
                    'key'               => 'field_help_end_accordion',
                    'label'             => '',
                    'name'              => 'end_accordion',
                    'type'              => 'accordion',
                    'instructions'      => '',
                    'required'          => 0,
                    'conditional_logic' => 0,
                    'wrapper'           => array(
                        'width' => '',
                        'class' => '',
                        'id'    => '',
                    ),
                    'open'              => 0,
                    'multi_expand'      => 0,
                    'endpoint'          => 1,
                ),
            ),
            'location'              => array(
                array(
                    array(
                        'param'    => 'block',
                        'operator' => '==',
                        'value'    => 'acf/help-section',
                    ),
                ),
            ),
            'menu_order'            => 0,
            'position'              => 'normal',
            'style'                 => 'default',
            'label_placement'       => 'top',
            'instruction_placement' => 'label',
            'hide_on_screen'        => '',
            'active'                => true,
            'description'           => '',
            'show_in_rest'          => 0,
        )
    );
}
add_action( 'acf/init', 'shahacfblocks_register_help_section_fields' );

/**
 * Enqueue block styles
 */
function shahacfblocks_enqueue_block_styles() {
    // Enqueue Hero Section styles
    wp_enqueue_style(
        'shahacfblocks-hero-section',
        get_template_directory_uri() . '/blocks/hero-section/style.css',
        array(),
        _S_VERSION
    );
    
    // Enqueue Help Section styles
    wp_enqueue_style(
        'shahacfblocks-help-section',
        get_template_directory_uri() . '/blocks/help-section/style.css',
        array(),
        _S_VERSION
    );
}
add_action( 'wp_enqueue_scripts', 'shahacfblocks_enqueue_block_styles' );
add_action( 'enqueue_block_editor_assets', 'shahacfblocks_enqueue_block_styles' );

/**
 * Enqueue block scripts
 */
function shahacfblocks_enqueue_block_scripts() {
    // Enqueue Hero Section script
    wp_enqueue_script(
        'shahacfblocks-hero-section',
        get_template_directory_uri() . '/blocks/hero-section/script.js',
        array('jquery'),
        _S_VERSION,
        true
    );
    
    // Enqueue Help Section script
    wp_enqueue_script(
        'shahacfblocks-help-section',
        get_template_directory_uri() . '/blocks/help-section/script.js',
        array('jquery'),
        _S_VERSION,
        true
    );
}
add_action( 'wp_enqueue_scripts', 'shahacfblocks_enqueue_block_scripts' );
