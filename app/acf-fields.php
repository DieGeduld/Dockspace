<?php

namespace App;

/**
 * Register ACF Flexible Content Field Group
 * 
 * Put this file in app/acf-fields.php and include it in your setup.php
 * or use ACF's local JSON feature
 */

add_action('acf/init', function() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group([
        'key' => 'group_flexible_content_modules',
        'title' => __('Page Modules', 'dockspace'),
        'fields' => [
            [
                'key' => 'field_modules',
                'label' => __('Modules', 'dockspace'),
                'name' => 'modules',
                'type' => 'flexible_content',
                'instructions' => __('Add modules and arrange them as you like.', 'dockspace'),
                'required' => 0,
                'layouts' => [
                    
                    // ===========================================
                    // HERO MODULE
                    // ===========================================
                    'layout_hero' => [
                        'key' => 'layout_hero',
                        'name' => 'hero',
                        'label' => __('Hero Section', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_hero_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_hero_media_type',
                                'label' => __('Media Type', 'dockspace'),
                                'name' => 'media_type',
                                'type' => 'button_group',
                                'choices' => [
                                    'image' => __('Image', 'dockspace'),
                                    'slider' => __('Slider', 'dockspace'),
                                    'video' => __('Video', 'dockspace'),
                                ],
                                'default_value' => 'image',
                            ],
                            [
                                'key' => 'field_hero_image',
                                'label' => __('Background Image', 'dockspace'),
                                'name' => 'background_image',
                                'type' => 'image',
                                'return_format' => 'array',
                                'preview_size' => 'medium',
                                'wrapper' => [
                                    'class' => 'dockspace-focus-target',
                                    'width' => '50',
                                ],
                                'conditional_logic' => [
                                    [
                                        [
                                            'field' => 'field_hero_media_type',
                                            'operator' => '==',
                                            'value' => 'image',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_hero_gallery',
                                'label' => __('Background Gallery', 'dockspace'),
                                'name' => 'background_gallery',
                                'type' => 'gallery',
                                'return_format' => 'array',
                                'preview_size' => 'medium',
                                'wrapper' => [
                                    'class' => 'dockspace-focus-target',
                                    'width' => '50',
                                ],
                                'conditional_logic' => [
                                    [
                                        [
                                            'field' => 'field_hero_media_type',
                                            'operator' => '==',
                                            'value' => 'slider',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_hero_video',
                                'label' => __('Background Video', 'dockspace'),
                                'name' => 'background_video',
                                'type' => 'file',
                                'return_format' => 'array',
                                'library' => 'all',
                                'min_size' => '',
                                'max_size' => '',
                                'mime_types' => 'mp4,webm',
                                'wrapper' => [
                                    'width' => '50',
                                ],
                                'conditional_logic' => [
                                    [
                                        [
                                            'field' => 'field_hero_media_type',
                                            'operator' => '==',
                                            'value' => 'video',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_hero_options_group',
                                'label' => __('Options', 'dockspace'),
                                'name' => 'hero_options',
                                'type' => 'group',
                                'layout' => 'block',
                                'wrapper' => [
                                    'width' => '50',
                                ],
                                'sub_fields' => [
                                    [
                                        'key' => 'field_hero_image_display_mode',
                                        'label' => __('Image Display Mode', 'dockspace'),
                                        'name' => 'image_display_mode',
                                        'type' => 'button_group',
                                        'choices' => [
                                            'background' => __('Background (Cover)', 'dockspace'),
                                            'inline' => __('Inline (Natural Height)', 'dockspace'),
                                        ],
                                        'default_value' => 'background',
                                        'conditional_logic' => [
                                            [
                                                [
                                                    'field' => 'field_hero_media_type',
                                                    'operator' => '==',
                                                    'value' => 'image',
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'key' => 'field_hero_height',
                                        'label' => __('Height', 'dockspace'),
                                        'name' => 'height',
                                        'type' => 'select',
                                        'choices' => [
                                            'small' => __('Small (50vh)', 'dockspace'),
                                            'medium' => __('Medium (70vh)', 'dockspace'),
                                            'large' => __('Large (100vh)', 'dockspace'),
                                        ],
                                        'default_value' => 'medium',
                                        'conditional_logic' => [
                                                [
                                                    'field' => 'field_hero_image_display_mode',
                                                    'operator' => '==',
                                                    'value' => 'background',
                                                ],
                                            ],
                                            [
                                                [
                                                    'field' => 'field_hero_media_type',
                                                    'operator' => '!=',
                                                    'value' => 'image', // Show height for Video / Slider
                                                ],
                                            ],
                                    ],
                                    [
                                        'key' => 'field_hero_focus_point',
                                        'label' => __('Image Focus Point', 'dockspace'),
                                        'name' => 'focus_point',
                                        'type' => 'text',
                                        'default_value' => '50% 50%',
                                        'wrapper' => [
                                            'class' => 'dockspace-focus-input dockspace-hide-ui',
                                            'id' => 'dockspace-focus-wrapper-id',
                                        ],
                                        'instructions' => __('Click on the image above to set the focal point.', 'dockspace'),
                                        'conditional_logic' => [
                                            [
                                                [
                                                    'field' => 'field_hero_image_display_mode',
                                                    'operator' => '==',
                                                    'value' => 'background',
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'key' => 'field_hero_overlay_opacity',
                                        'label' => __('Dark Overlay Opacity', 'dockspace'),
                                        'name' => 'overlay_opacity',
                                        'type' => 'range',
                                        'min' => 0,
                                        'max' => 100,
                                        'default_value' => 30,
                                    ],
                                    [
                                        'key' => 'field_hero_enable_parallax',
                                        'label' => __('Parallax Effect', 'dockspace'),
                                        'name' => 'enable_parallax',
                                        'type' => 'true_false',
                                        'ui' => 1,
                                        'conditional_logic' => [
                                            [
                                                [
                                                    'field' => 'field_hero_media_type',
                                                    'operator' => '==',
                                                    'value' => 'image',
                                                ],
                                                [
                                                    'field' => 'field_hero_image_display_mode',
                                                    'operator' => '==',
                                                    'value' => 'background',
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'key' => 'field_hero_scroll_indicator',
                                        'label' => __('Scroll Down Indicator', 'dockspace'),
                                        'name' => 'enable_scroll_indicator',
                                        'type' => 'true_false',
                                        'ui' => 1,
                                    ],
                                    [
                                        'key' => 'field_hero_animate_text',
                                        'label' => __('Animate Text Entrance', 'dockspace'),
                                        'name' => 'enable_entrance_animation',
                                        'type' => 'true_false',
                                        'ui' => 1,
                                        'default_value' => 1,
                                    ],
                                    [
                                        'key' => 'field_hero_slider_transition',
                                        'label' => __('Slider Transition', 'dockspace'),
                                        'name' => 'slider_transition',
                                        'type' => 'select',
                                        'choices' => [
                                            'fade' => __('Fade', 'dockspace'),
                                            'slide' => __('Slide', 'dockspace'),
                                            'cube' => __('Cube', 'dockspace'),
                                            'coverflow' => __('Coverflow', 'dockspace'),
                                            'flip' => __('Flip', 'dockspace'),
                                        ],
                                        'default_value' => 'fade',
                                        'conditional_logic' => [
                                            [
                                                [
                                                    'field' => 'field_hero_media_type',
                                                    'operator' => '==',
                                                    'value' => 'slider',
                                                ],
                                            ],
                                        ],
                                        ],

                                    [
                                        'key' => 'field_hero_slider_speed',
                                        'label' => __('Transition Speed (ms)', 'dockspace'),
                                        'name' => 'slider_speed',
                                        'type' => 'number',
                                        'default_value' => 1000,
                                        'display' => 'inline', // Attempt to save space? Actually ACF group handles layout.
                                        'wrapper' => ['width' => '50'],
                                        'conditional_logic' => [
                                            [
                                                [
                                                    'field' => 'field_hero_media_type',
                                                    'operator' => '==',
                                                    'value' => 'slider',
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'key' => 'field_hero_slider_autoplay',
                                        'label' => __('Autoplay Delay (ms)', 'dockspace'),
                                        'name' => 'slider_autoplay',
                                        'type' => 'number',
                                        'default_value' => 5000,
                                        'wrapper' => ['width' => '50'],
                                        'conditional_logic' => [
                                            [
                                                [
                                                    'field' => 'field_hero_media_type',
                                                    'operator' => '==',
                                                    'value' => 'slider',
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'key' => 'field_hero_slider_navigation',
                                        'label' => __('Show Arrows', 'dockspace'),
                                        'name' => 'slider_navigation',
                                        'type' => 'true_false',
                                        'ui' => 1,
                                        'default_value' => 1,
                                        'wrapper' => ['width' => '50'],
                                        'conditional_logic' => [
                                            [
                                                [
                                                    'field' => 'field_hero_media_type',
                                                    'operator' => '==',
                                                    'value' => 'slider',
                                                ],
                                            ],
                                        ],
                                    ],
                                    [
                                        'key' => 'field_hero_slider_pagination',
                                        'label' => __('Show Dots', 'dockspace'),
                                        'name' => 'slider_pagination',
                                        'type' => 'true_false',
                                        'ui' => 1,
                                        'default_value' => 1,
                                        'wrapper' => ['width' => '50'],
                                        'conditional_logic' => [
                                            [
                                                [
                                                    'field' => 'field_hero_media_type',
                                                    'operator' => '==',
                                                    'value' => 'slider',
                                                ],
                                            ],
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_hero_video',
                                'label' => __('Background Video', 'dockspace'),
                                'name' => 'background_video',
                                'type' => 'file',
                                'return_format' => 'array',
                                'mime_types' => 'mp4,webm',
                                'wrapper' => [
                                    'width' => '50',
                                ],
                                'conditional_logic' => [
                                    [
                                        [
                                            'field' => 'field_hero_media_type',
                                            'operator' => '==',
                                            'value' => 'video',
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_hero_overlay_text',
                                'label' => __('Overlay Text', 'dockspace'),
                                'name' => 'overlay_text',
                                'type' => 'textarea',
                                'instructions' => __('Each line is displayed separately', 'dockspace'),
                                'rows' => 3,
                            ],
                            [
                                'key' => 'field_hero_buttons',
                                'label' => __('Buttons', 'dockspace'),
                                'name' => 'buttons',
                                'type' => 'repeater',
                                'layout' => 'table',
                                'button_label' => __('Add Button', 'dockspace'),
                                'sub_fields' => [
                                    [
                                        'key' => 'field_hero_btn_link',
                                        'label' => __('Link', 'dockspace'),
                                        'name' => 'link',
                                        'type' => 'link',
                                    ],
                                    [
                                        'key' => 'field_hero_btn_style',
                                        'label' => __('Style', 'dockspace'),
                                        'name' => 'style',
                                        'type' => 'select',
                                        'choices' => [
                                            'primary' => __('Primary (Solid)', 'dockspace'),
                                            'outline' => __('Secondary (Outline)', 'dockspace'),
                                        ],
                                        'default_value' => 'primary',
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_hero_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],


                            [
                                'key' => 'field_hero_text_color',
                                'label' => __('Text Color', 'dockspace'),
                                'name' => 'text_color',
                                'type' => 'color_picker',
                                'default_value' => '#ffffff',
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // TEXT-IMAGE MODULE
                    // ===========================================
                    'layout_text_image' => [
                        'key' => 'layout_text_image',
                        'name' => 'text_image',
                        'label' => __('Text with Image', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_ti_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_ti_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_ti_content',
                                'label' => __('Content', 'dockspace'),
                                'name' => 'content',
                                'type' => 'wysiwyg',
                                'media_upload' => 0,
                                'toolbar' => 'basic',
                            ],
                            [
                                'key' => 'field_ti_button',
                                'label' => __('Button', 'dockspace'),
                                'name' => 'button',
                                'type' => 'link',
                            ],
                            [
                                'key' => 'field_ti_image',
                                'label' => __('Image', 'dockspace'),
                                'name' => 'image',
                                'type' => 'image',
                                'return_format' => 'array',
                                'preview_size' => 'medium',
                            ],
                            [
                                'key' => 'field_ti_lightbox',
                                'label' => __('Enable Lightbox', 'dockspace'),
                                'name' => 'enable_lightbox',
                                'type' => 'true_false',
                                'default_value' => 1,
                                'ui' => 1,
                            ],
                            [
                                'key' => 'field_ti_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_ti_layout',
                                'label' => __('Layout', 'dockspace'),
                                'name' => 'layout',
                                'type' => 'button_group',
                                'choices' => [
                                    'text_left' => __('Text left / Image right', 'dockspace'),
                                    'text_right' => __('Text right / Image left', 'dockspace'),
                                ],
                                'default_value' => 'text_left',
                            ],
                            [
                                'key' => 'field_ti_background',
                                'label' => __('Background Color', 'dockspace'),
                                'name' => 'background',
                                'type' => 'select',
                                'choices' => [
                                    'white' => __('White', 'dockspace'),
                                    'light' => __('Light Gray', 'dockspace'),
                                    'dark' => __('Dark', 'dockspace'),
                                ],
                                'default_value' => 'white',
                            ],
                            [
                                'key' => 'field_ti_image_ratio',
                                'label' => __('Image Format', 'dockspace'),
                                'name' => 'image_ratio',
                                'type' => 'select',
                                'choices' => [
                                    '4/3' => __('4:3 (Default)', 'dockspace'),
                                    '16/9' => '16:9',
                                    '1/1' => __('1:1 (Square)', 'dockspace'),
                                    'auto' => __('Original', 'dockspace'),
                                ],
                                'default_value' => '4/3',
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // BANNER/QUOTE MODULE
                    // ===========================================
                    'layout_banner_quote' => [
                        'key' => 'layout_banner_quote',
                        'name' => 'banner_quote',
                        'label' => __('Banner / Quote', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_bq_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_bq_quote',
                                'label' => __('Quote / Text', 'dockspace'),
                                'name' => 'quote',
                                'type' => 'textarea',
                                'rows' => 3,
                            ],
                            [
                                'key' => 'field_bq_subline',
                                'label' => __('Subline', 'dockspace'),
                                'name' => 'subline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_bq_background_image',
                                'label' => __('Background Image', 'dockspace'),
                                'name' => 'background_image',
                                'type' => 'image',
                                'return_format' => 'array',
                            ],
                            [
                                'key' => 'field_bq_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_bq_height',
                                'label' => __('Height', 'dockspace'),
                                'name' => 'height',
                                'type' => 'select',
                                'choices' => [
                                    'small' => __('Small (40vh)', 'dockspace'),
                                    'medium' => __('Medium (50vh)', 'dockspace'),
                                    'large' => __('Large (70vh)', 'dockspace'),
                                ],
                                'default_value' => 'medium',
                            ],
                            [
                                'key' => 'field_bq_overlay_opacity',
                                'label' => __('Dark Overlay Opacity', 'dockspace'),
                                'name' => 'overlay_opacity',
                                'type' => 'range',
                                'min' => 0,
                                'max' => 100,
                                'default_value' => 40,
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // GALLERY MODULE
                    // ===========================================
                    'layout_gallery' => [
                        'key' => 'layout_gallery',
                        'name' => 'gallery',
                        'label' => __('Image Gallery', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_gal_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_gal_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_gal_images',
                                'label' => __('Images', 'dockspace'),
                                'name' => 'images',
                                'type' => 'gallery',
                                'return_format' => 'array',
                                'preview_size' => 'medium',
                                'library' => 'all',
                            ],
                            [
                                'key' => 'field_gal_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_gal_layout',
                                'label' => __('Layout', 'dockspace'),
                                'name' => 'layout',
                                'type' => 'select',
                                'choices' => [
                                    'masonry' => 'Masonry',
                                    'grid' => __('Uniform Grid', 'dockspace'),
                                    'slider' => __('Slider', 'dockspace'),
                                ],
                                'default_value' => 'masonry',
                            ],
                            [
                                'key' => 'field_gal_columns',
                                'label' => __('Columns (Desktop)', 'dockspace'),
                                'name' => 'columns',
                                'type' => 'select',
                                'choices' => [
                                    '2' => __('2 Columns', 'dockspace'),
                                    '3' => __('3 Columns', 'dockspace'),
                                    '4' => __('4 Columns', 'dockspace'),
                                ],
                                'default_value' => '4',
                            ],
                            [
                                'key' => 'field_gal_lightbox',
                                'label' => __('Activate Lightbox', 'dockspace'),
                                'name' => 'lightbox',
                                'type' => 'true_false',
                                'default_value' => 1,
                                'ui' => 1,
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // MAP MODULE
                    // ===========================================
                    'layout_map' => [
                        'key' => 'layout_map',
                        'name' => 'map',
                        'label' => __('Map & Directions', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_map_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_map_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_map_embed_code',
                                'label' => __('Google Maps Embed Code', 'dockspace'),
                                'name' => 'embed_code',
                                'type' => 'textarea',
                                'instructions' => __('Paste the iframe code from Google Maps here', 'dockspace'),
                                'rows' => 4,
                            ],
                            [
                                'key' => 'field_map_info_items',
                                'label' => __('Info Areas', 'dockspace'),
                                'name' => 'info_items',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'button_label' => __('Add Info', 'dockspace'),
                                'sub_fields' => [
                                    [
                                        'key' => 'field_map_info_icon',
                                        'label' => __('Icon', 'dockspace'),
                                        'name' => 'icon',
                                        'type' => 'select',
                                        'choices' => [
                                            'location' => __('Location', 'dockspace'),
                                            'car' => __('Car', 'dockspace'),
                                            'train' => __('Public Transport', 'dockspace'),
                                            'bike' => __('Bicycle', 'dockspace'),
                                            'phone' => __('Phone', 'dockspace'),
                                            'mail' => __('E-Mail', 'dockspace'),
                                        ],
                                    ],
                                    [
                                        'key' => 'field_map_info_title',
                                        'label' => __('Title', 'dockspace'),
                                        'name' => 'title',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_map_info_content',
                                        'label' => __('Content', 'dockspace'),
                                        'name' => 'content',
                                        'type' => 'wysiwyg',
                                        'toolbar' => 'basic',
                                        'media_upload' => 0,
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_map_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_map_style',
                                'label' => __('Map Style', 'dockspace'),
                                'name' => 'map_style',
                                'type' => 'select',
                                'choices' => [
                                    'default' => __('Standard', 'dockspace'),
                                    'grayscale' => __('Grayscale', 'dockspace'),
                                ],
                                'default_value' => 'grayscale',
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // STATS MODULE
                    // ===========================================
                    'layout_stats' => [
                        'key' => 'layout_stats',
                        'name' => 'stats',
                        'label' => __('Facts & Figures', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_stats_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_stats_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_stats_items',
                                'label' => __('Stats', 'dockspace'),
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'table',
                                'button_label' => __('Add Statistic', 'dockspace'),
                                'max' => 6,
                                'sub_fields' => [
                                    [
                                        'key' => 'field_stats_value',
                                        'label' => __('Value', 'dockspace'),
                                        'name' => 'value',
                                        'type' => 'text',
                                        'instructions' => 'z.B. 2011, 25+, 2.500 m²',
                                    ],
                                    [
                                        'key' => 'field_stats_label',
                                        'label' => __('Label', 'dockspace'),
                                        'name' => 'label',
                                        'type' => 'text',
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_stats_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_stats_background',
                                'label' => __('Background', 'dockspace'),
                                'name' => 'background',
                                'type' => 'select',
                                'choices' => [
                                    'dark' => __('Dark', 'dockspace'),
                                    'light' => __('Light', 'dockspace'),
                                    'primary' => __('Primary Color', 'dockspace'),
                                ],
                                'default_value' => 'dark',
                            ],
                            [
                                'key' => 'field_stats_animate',
                                'label' => __('Counter Animation', 'dockspace'),
                                'name' => 'animate',
                                'type' => 'true_false',
                                'default_value' => 1,
                                'ui' => 1,
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // TESTIMONIALS MODULE
                    // ===========================================
                    'layout_testimonials' => [
                        'key' => 'layout_testimonials',
                        'name' => 'testimonials',
                        'label' => __('Testimonials', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_test_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_test_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_test_items',
                                'label' => __('Testimonials', 'dockspace'),
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'button_label' => __('Add Testimonial', 'dockspace'),
                                'sub_fields' => [
                                    [
                                        'key' => 'field_test_avatar',
                                        'label' => __('Photo', 'dockspace'),
                                        'name' => 'avatar',
                                        'type' => 'image',
                                        'return_format' => 'array',
                                        'preview_size' => 'thumbnail',
                                    ],
                                    [
                                        'key' => 'field_test_name',
                                        'label' => 'Name',
                                        'name' => 'name',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_test_position',
                                        'label' => __('Position / Company', 'dockspace'),
                                        'name' => 'position',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_test_quote',
                                        'label' => __('Quote', 'dockspace'),
                                        'name' => 'quote',
                                        'type' => 'textarea',
                                        'rows' => 3,
                                    ],
                                    [
                                        'key' => 'field_test_rating',
                                        'label' => __('Rating (Stars)', 'dockspace'),
                                        'name' => 'rating',
                                        'type' => 'range',
                                        'min' => 0,
                                        'max' => 5,
                                        'default_value' => 5,
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_test_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_test_layout',
                                'label' => __('Layout', 'dockspace'),
                                'name' => 'layout',
                                'type' => 'select',
                                'choices' => [
                                    'grid' => __('Grid', 'dockspace'),
                                    'slider' => __('Slider', 'dockspace'),
                                ],
                                'default_value' => 'grid',
                            ],
                            [
                                'key' => 'field_test_show_rating',
                                'label' => __('Show Stars', 'dockspace'),
                                'name' => 'show_rating',
                                'type' => 'true_false',
                                'default_value' => 1,
                                'ui' => 1,
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // TIMELINE MODULE
                    // ===========================================
                    'layout_timeline' => [
                        'key' => 'layout_timeline',
                        'name' => 'timeline',
                        'label' => __('Timeline / History', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_tl_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_tl_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_tl_items',
                                'label' => __('Timeline Entries', 'dockspace'),
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'button_label' => __('Add Entry', 'dockspace'),
                                'sub_fields' => [
                                    [
                                        'key' => 'field_tl_year',
                                        'label' => __('Year / Date', 'dockspace'),
                                        'name' => 'year',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_tl_title',
                                        'label' => __('Title', 'dockspace'),
                                        'name' => 'title',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_tl_content',
                                        'label' => __('Description', 'dockspace'),
                                        'name' => 'content',
                                        'type' => 'textarea',
                                        'rows' => 3,
                                    ],
                                    [
                                        'key' => 'field_tl_image',
                                        'label' => __('Image', 'dockspace'),
                                        'name' => 'image',
                                        'type' => 'image',
                                        'return_format' => 'array',
                                        'preview_size' => 'thumbnail',
                                    ],
                                    [
                                        'key' => 'field_tl_highlight',
                                        'label' => __('Highlight', 'dockspace'),
                                        'name' => 'highlight',
                                        'type' => 'true_false',
                                        'ui' => 1,
                                    ],
                                ],
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // FAQ MODULE
                    // ===========================================
                    'layout_faq' => [
                        'key' => 'layout_faq',
                        'name' => 'faq',
                        'label' => __('FAQ / Frequently Asked Questions', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_faq_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_faq_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_faq_items',
                                'label' => __('Questions & Answers', 'dockspace'),
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'button_label' => __('Add Question', 'dockspace'),
                                'sub_fields' => [
                                    [
                                        'key' => 'field_faq_question',
                                        'label' => __('Question', 'dockspace'),
                                        'name' => 'question',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_faq_answer',
                                        'label' => __('Answer', 'dockspace'),
                                        'name' => 'answer',
                                        'type' => 'wysiwyg',
                                        'toolbar' => 'basic',
                                        'media_upload' => 0,
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_faq_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_faq_allow_multiple',
                                'label' => __('Allow multiple open', 'dockspace'),
                                'name' => 'allow_multiple',
                                'type' => 'true_false',
                                'default_value' => 0,
                                'ui' => 1,
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // CONTACT FORM MODULE
                    // ===========================================
                    'layout_contact_form' => [
                        'key' => 'layout_contact_form',
                        'name' => 'contact_form',
                        'label' => __('Contact Form', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_cf_tab_content',
                                'label' => __('Content', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_cf_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_cf_intro',
                                'label' => __('Intro Text', 'dockspace'),
                                'name' => 'intro',
                                'type' => 'textarea',
                                'rows' => 2,
                            ],
                            [
                                'key' => 'field_cf_fields',
                                'label' => __('Form Fields', 'dockspace'),
                                'name' => 'fields',
                                'type' => 'flexible_content',
                                'button_label' => __('Add Field', 'dockspace'),
                                'layouts' => [
                                    'layout_field_text' => [
                                        'key' => 'layout_field_text',
                                        'name' => 'text',
                                        'label' => __('Text Field', 'dockspace'),
                                        'display' => 'block',
                                        'sub_fields' => [
                                            ['key' => 'field_ft_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'required' => 1, 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_ft_place', 'label' => 'Placeholder', 'name' => 'placeholder', 'type' => 'text', 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_ft_req', 'label' => 'Required', 'name' => 'required', 'type' => 'true_false', 'ui' => 1, 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_ft_width', 'label' => 'Width', 'name' => 'width', 'type' => 'select', 'choices' => ['full'=>'Full', 'half'=>'Half'], 'default_value' => 'full', 'wrapper' => ['width' => '33']],
                                        ],
                                    ],
                                    'layout_field_email' => [
                                        'key' => 'layout_field_email',
                                        'name' => 'email',
                                        'label' => __('Email Field', 'dockspace'),
                                        'display' => 'block',
                                        'sub_fields' => [
                                            ['key' => 'field_fe_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'required' => 1, 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_fe_place', 'label' => 'Placeholder', 'name' => 'placeholder', 'type' => 'text', 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_fe_req', 'label' => 'Required', 'name' => 'required', 'type' => 'true_false', 'ui' => 1, 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_fe_width', 'label' => 'Width', 'name' => 'width', 'type' => 'select', 'choices' => ['full'=>'Full', 'half'=>'Half'], 'default_value' => 'full', 'wrapper' => ['width' => '33']],
                                        ],
                                    ],
                                    'layout_field_textarea' => [
                                        'key' => 'layout_field_textarea',
                                        'name' => 'textarea',
                                        'label' => __('Text Area (Message)', 'dockspace'),
                                        'display' => 'block',
                                        'sub_fields' => [
                                            ['key' => 'field_fa_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'required' => 1, 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_fa_place', 'label' => 'Placeholder', 'name' => 'placeholder', 'type' => 'text', 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_fa_req', 'label' => 'Required', 'name' => 'required', 'type' => 'true_false', 'ui' => 1, 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_fa_width', 'label' => 'Width', 'name' => 'width', 'type' => 'select', 'choices' => ['full'=>'Full', 'half'=>'Half'], 'default_value' => 'full', 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_fa_rows', 'label' => 'Rows', 'name' => 'rows', 'type' => 'number', 'default_value' => 4, 'wrapper' => ['width' => '33']],
                                        ],
                                    ],
                                    'layout_field_file' => [
                                        'key' => 'layout_field_file',
                                        'name' => 'file',
                                        'label' => __('File Upload', 'dockspace'),
                                        'display' => 'block',
                                        'sub_fields' => [
                                            ['key' => 'field_ff_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'required' => 1, 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_ff_req', 'label' => 'Required', 'name' => 'required', 'type' => 'true_false', 'ui' => 1, 'wrapper' => ['width' => '25']],
                                            ['key' => 'field_ff_width', 'label' => 'Width', 'name' => 'width', 'type' => 'select', 'choices' => ['full'=>'Full', 'half'=>'Half'], 'default_value' => 'full', 'wrapper' => ['width' => '25']],
                                            [
                                                'key' => 'field_ff_types',
                                                'label' => __('Allowed File Types', 'dockspace'),
                                                'name' => 'allowed_types',
                                                'type' => 'select',
                                                'choices' => [
                                                    'all' => __('All Supported Types', 'dockspace'),
                                                    'images' => __('Images only (jpg, png, gif)', 'dockspace'),
                                                    'docs' => __('Documents only (pdf, doc, docx)', 'dockspace'),
                                                ],
                                                'default_value' => 'all',
                                                'wrapper' => ['width' => '100'],
                                            ]
                                        ],
                                    ],
                                    'layout_field_select' => [
                                        'key' => 'layout_field_select',
                                        'name' => 'select',
                                        'label' => __('Dropdown Select', 'dockspace'),
                                        'display' => 'block',
                                        'sub_fields' => [
                                            ['key' => 'field_fs_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'required' => 1, 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_fs_place', 'label' => 'Placeholder (Empty Option)', 'name' => 'placeholder', 'type' => 'text', 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_fs_req', 'label' => 'Required', 'name' => 'required', 'type' => 'true_false', 'ui' => 1, 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_fs_width', 'label' => 'Width', 'name' => 'width', 'type' => 'select', 'choices' => ['full'=>'Full', 'half'=>'Half'], 'default_value' => 'full', 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_fs_opts', 'label' => 'Options', 'name' => 'options', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'One option per line.'],
                                        ],
                                    ],
                                    'layout_field_checkbox' => [
                                        'key' => 'layout_field_checkbox',
                                        'name' => 'checkbox',
                                        'label' => __('Checkbox Group', 'dockspace'),
                                        'display' => 'block',
                                        'sub_fields' => [
                                            ['key' => 'field_fc_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'required' => 1, 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_fc_req', 'label' => 'Required', 'name' => 'required', 'type' => 'true_false', 'ui' => 1, 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_fc_width', 'label' => 'Width', 'name' => 'width', 'type' => 'select', 'choices' => ['full'=>'Full', 'half'=>'Half'], 'default_value' => 'full', 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_fc_opts', 'label' => 'Options', 'name' => 'options', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'One option per line.'],
                                        ],
                                    ],
                                    'layout_field_radio' => [
                                        'key' => 'layout_field_radio',
                                        'name' => 'radio',
                                        'label' => __('Radio Group', 'dockspace'),
                                        'display' => 'block',
                                        'sub_fields' => [
                                            ['key' => 'field_fr_label', 'label' => 'Label', 'name' => 'label', 'type' => 'text', 'required' => 1, 'wrapper' => ['width' => '50']],
                                            ['key' => 'field_fr_req', 'label' => 'Required', 'name' => 'required', 'type' => 'true_false', 'ui' => 1, 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_fr_width', 'label' => 'Width', 'name' => 'width', 'type' => 'select', 'choices' => ['full'=>'Full', 'half'=>'Half'], 'default_value' => 'full', 'wrapper' => ['width' => '33']],
                                            ['key' => 'field_fr_opts', 'label' => 'Options', 'name' => 'options', 'type' => 'textarea', 'rows' => 3, 'instructions' => 'One option per line.'],
                                        ],
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_cf_submit_label',
                                'label' => __('Submit Button Label', 'dockspace'),
                                'name' => 'submit_label',
                                'type' => 'text',
                                'default_value' => __('Send Message', 'dockspace'),
                            ],
                            [
                                'key' => 'field_cf_success_message',
                                'label' => __('Success Message', 'dockspace'),
                                'name' => 'success_message',
                                'type' => 'textarea',
                                'rows' => 2,
                                'default_value' => __('Thank you for your message. We will get back to you shortly.', 'dockspace'),
                            ],
                            [
                                'key' => 'field_cf_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_cf_email_recipient',
                                'label' => __('Recipient Email (Admin)', 'dockspace'),
                                'name' => 'email_recipient',
                                'type' => 'email',
                                'instructions' => __('Leave empty to use site admin email.', 'dockspace'),
                            ],
                            [
                                'key' => 'field_cf_subject_default',
                                'label' => __('Email Subject', 'dockspace'),
                                'name' => 'subject',
                                'type' => 'text',
                                'default_value' => 'New Contact Form Submission',
                            ],
                            [
                                'key' => 'field_cf_width',
                                'label' => __('Container Width', 'dockspace'),
                                'name' => 'width',
                                'type' => 'select',
                                'choices' => [
                                    'narrow' => __('Narrow (max-w-3xl)', 'dockspace'),
                                    'normal' => __('Normal (max-w-5xl)', 'dockspace'),
                                    'wide' => __('Wide (max-w-7xl)', 'dockspace'),
                                ],
                                'default_value' => 'narrow',
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // DIVIDER MODULE
                    // ===========================================
                    'layout_divider' => [
                        'key' => 'layout_divider',
                        'name' => 'divider',
                        'label' => __('Divider', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_div_margin',
                                'label' => __('Spacing (Margin Top/Bottom)', 'dockspace'),
                                'name' => 'margin',
                                'type' => 'select',
                                'choices' => [
                                    'small' => __('Small', 'dockspace'),
                                    'medium' => __('Medium', 'dockspace'),
                                    'large' => __('Large', 'dockspace'),
                                    'none' => __('None', 'dockspace'),
                                ],
                                'default_value' => 'small',
                            ],
                            [
                                'key' => 'field_div_line',
                                'label' => __('Show Line', 'dockspace'),
                                'name' => 'line',
                                'type' => 'true_false',
                                'default_value' => 1,
                                'ui' => 1,
                            ],
                        ],
                    ],
                    
                    // ===========================================
                    // FEATURES GRID MODULE
                    // ===========================================
                    'layout_features_grid' => [
                        'key' => 'layout_features_grid',
                        'name' => 'features_grid',
                        'label' => __('Features / Services Grid', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_feat_headline',
                                'label' => __('Section Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_feat_intro',
                                'label' => __('Section Intro', 'dockspace'),
                                'name' => 'intro',
                                'type' => 'textarea',
                                'rows' => 2,
                            ],
                            [
                                'key' => 'field_feat_items',
                                'label' => __('Features', 'dockspace'),
                                'name' => 'items',
                                'type' => 'repeater',
                                'button_label' => __('Add Feature', 'dockspace'),
                                'layout' => 'block',
                                'sub_fields' => [
                                    [
                                        'key' => 'field_feat_item_icon',
                                        'label' => __('Icon', 'dockspace'),
                                        'name' => 'icon',
                                        'type' => 'text',
                                        'instructions' => __('SVG Code or Icon Class', 'dockspace'),
                                    ],
                                    [
                                        'key' => 'field_feat_item_title',
                                        'label' => __('Title', 'dockspace'),
                                        'name' => 'title',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_feat_item_text',
                                        'label' => __('Description', 'dockspace'),
                                        'name' => 'text',
                                        'type' => 'textarea',
                                        'rows' => 3,
                                    ],
                                    [
                                        'key' => 'field_feat_item_link',
                                        'label' => __('Link (Optional)', 'dockspace'),
                                        'name' => 'link',
                                        'type' => 'url',
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_feat_columns',
                                'label' => __('Columns', 'dockspace'),
                                'name' => 'columns',
                                'type' => 'select',
                                'choices' => [
                                    '2' => '2 Columns',
                                    '3' => '3 Columns',
                                    '4' => '4 Columns',
                                ],
                                'default_value' => '3',
                            ],
                        ],
                    ],

                    // ===========================================
                    // LATEST NEWS / BLOG MODULE
                    // ===========================================
                    'layout_blog_feed' => [
                        'key' => 'layout_blog_feed',
                        'name' => 'blog_feed',
                        'label' => __('Latest News / Blog', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_blog_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_blog_category',
                                'label' => __('Category', 'dockspace'),
                                'name' => 'category',
                                'type' => 'taxonomy',
                                'taxonomy' => 'category',
                                'field_type' => 'select',
                                'allow_null' => 1,
                                'add_term' => 0,
                            ],
                            [
                                'key' => 'field_blog_count',
                                'label' => __('Number of Posts', 'dockspace'),
                                'name' => 'count',
                                'type' => 'number',
                                'default_value' => 3,
                            ],
                            [
                                'key' => 'field_blog_layout',
                                'label' => __('Layout Style', 'dockspace'),
                                'name' => 'layout',
                                'type' => 'select',
                                'choices' => [
                                    'grid' => __('Grid', 'dockspace'),
                                    'carousel' => __('Carousel / Slider', 'dockspace'),
                                ],
                                'default_value' => 'grid',
                            ],
                        ],
                    ],

                    // ===========================================
                    // PARTNER LOGOS MODULE
                    // ===========================================
                    'layout_logo_grid' => [
                        'key' => 'layout_logo_grid',
                        'name' => 'logo_grid',
                        'label' => __('Partner / Client Logos', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_logo_headline',
                                'label' => __('Headline (Optional)', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_logo_gallery',
                                'label' => __('Logos', 'dockspace'),
                                'name' => 'logos',
                                'type' => 'gallery',
                                'preview_size' => 'medium',
                            ],
                            [
                                'key' => 'field_logo_grayscale',
                                'label' => __('Grayscale Effect', 'dockspace'),
                                'instructions' => __('Logos are black & white until hovered.', 'dockspace'),
                                'name' => 'grayscale',
                                'type' => 'true_false',
                                'default_value' => 1,
                                'ui' => 1,
                            ],
                        ],
                    ],

                    // ===========================================
                    // PRICING TABLE MODULE
                    // ===========================================
                    'layout_pricing' => [
                        'key' => 'layout_pricing',
                        'name' => 'pricing',
                        'label' => __('Pricing Tables', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_price_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_price_packages',
                                'label' => __('Packages', 'dockspace'),
                                'name' => 'packages',
                                'type' => 'repeater',
                                'button_label' => __('Add Package', 'dockspace'),
                                'layout' => 'block',
                                'sub_fields' => [
                                    [
                                        'key' => 'field_pkg_highlight',
                                        'label' => __('Is Best Value?', 'dockspace'),
                                        'name' => 'highlight',
                                        'type' => 'true_false',
                                        'ui' => 1,
                                    ],
                                    [
                                        'key' => 'field_pkg_title',
                                        'label' => __('Package Name', 'dockspace'),
                                        'name' => 'title',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_pkg_price',
                                        'label' => __('Price', 'dockspace'),
                                        'name' => 'price',
                                        'type' => 'text',
                                        'instructions' => __('e.g. "99€ / month"', 'dockspace'),
                                    ],
                                    [
                                        'key' => 'field_pkg_features',
                                        'label' => __('Features List', 'dockspace'),
                                        'name' => 'features',
                                        'type' => 'textarea',
                                        'instructions' => __('One feature per line', 'dockspace'),
                                        'rows' => 6,
                                    ],
                                    [
                                        'key' => 'field_pkg_cta',
                                        'label' => __('Button Label', 'dockspace'),
                                        'name' => 'cta_label',
                                        'type' => 'text',
                                        'default_value' => 'Choose Plan',
                                    ],
                                    [
                                        'key' => 'field_pkg_link',
                                        'label' => __('Button Link', 'dockspace'),
                                        'name' => 'cta_link',
                                        'type' => 'url',
                                    ],
                                ],
                            ],
                        ],
                    ],

                    // ===========================================
                    // TEAM MEMBERS MODULE
                    // ===========================================
                    'layout_team' => [
                        'key' => 'layout_team',
                        'name' => 'team',
                        'label' => __('Team Members', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                             [
                                'key' => 'field_team_headline',
                                'label' => __('Headline', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_team_members',
                                'label' => __('Members', 'dockspace'),
                                'name' => 'members',
                                'type' => 'repeater',
                                'button_label' => __('Add Member', 'dockspace'),
                                'layout' => 'block',
                                'sub_fields' => [
                                    [
                                        'key' => 'field_mem_image',
                                        'label' => __('Photo', 'dockspace'),
                                        'name' => 'image',
                                        'type' => 'image',
                                        'return_format' => 'array',
                                        'preview_size' => 'thumbnail',
                                    ],
                                    [
                                        'key' => 'field_mem_name',
                                        'label' => __('Name', 'dockspace'),
                                        'name' => 'name',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_mem_role',
                                        'label' => __('Position / Role', 'dockspace'),
                                        'name' => 'role',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_mem_email',
                                        'label' => __('Email (Optional)', 'dockspace'),
                                        'name' => 'email',
                                        'type' => 'email',
                                    ],
                                ],
                            ],
                        ],
                    ],

                    // ===========================================
                    // VIDEO POPUP MODULE
                    // ===========================================
                    'layout_video_popup' => [
                        'key' => 'layout_video_popup',
                        'name' => 'video_popup',
                        'label' => __('Video Popup / Modal', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_vid_poster',
                                'label' => __('Cover Image (Thumbnail)', 'dockspace'),
                                'name' => 'poster',
                                'type' => 'image',
                                'return_format' => 'array',
                                'preview_size' => 'medium',
                            ],
                            [
                                'key' => 'field_vid_url',
                                'label' => __('Video URL', 'dockspace'),
                                'name' => 'video_url',
                                'type' => 'url',
                                'instructions' => __('YouTube or Vimeo URL', 'dockspace'),
                            ],
                            [
                                'key' => 'field_vid_headline',
                                'label' => __('Overlay Headline (Optional)', 'dockspace'),
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                        ],
                    ],

                    // ===========================================
                    // CTA STRIP MODULE
                    // ===========================================
                    'layout_cta_strip' => [
                        'key' => 'layout_cta_strip',
                        'name' => 'cta_strip',
                        'label' => __('Call to Action (Strip)', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_cta_strip_text',
                                'label' => __('Headline / Text', 'dockspace'),
                                'name' => 'text',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_cta_strip_btn_label',
                                'label' => __('Button Label', 'dockspace'),
                                'name' => 'btn_label',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_cta_strip_btn_link',
                                'label' => __('Button Link', 'dockspace'),
                                'name' => 'btn_link',
                                'type' => 'url',
                            ],
                            [
                                'key' => 'field_cta_strip_bg',
                                'label' => __('Background', 'dockspace'),
                                'name' => 'bg_style',
                                'type' => 'select',
                                'choices' => [
                                    'primary' => __('Primary Color', 'dockspace'),
                                    'accent' => __('Accent Color', 'dockspace'),
                                    'dark' => __('Dark / Black', 'dockspace'),
                                ],
                                'default_value' => 'primary',
                            ],
                        ],
                    ],

                ],
                'button_label' => __('Add Module', 'dockspace'),
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'template-flexible.blade.php',
                ],
            ],
        ],
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
        'hide_on_screen' => ['the_content'],
        'active' => true,
    ]);

    // Theme Settings Field Group
    acf_add_local_field_group([
        'key' => 'group_theme_settings',
        'title' => __('Global Settings', 'dockspace'),
        'fields' => [
            // TAB: Identität / Header
            [
                'key' => 'field_tab_identity',
                'label' => __('Identity & Header', 'dockspace'),
                'type' => 'tab',
            ],
            [
                'key' => 'field_logo_type',
                'label' => __('Logo Type', 'dockspace'),
                'name' => 'logo_type',
                'type' => 'button_group',
                'choices' => [
                    'text' => __('Text', 'dockspace'),
                    'image' => __('Image / Logo', 'dockspace'),
                ],
                'default_value' => 'text',
                'wrapper' => [
                    'width' => '25',
                ],
            ],
            [
                'key' => 'field_company_name',
                'label' => __('Company Name (Text Logo)', 'dockspace'),
                'name' => 'company_name',
                'type' => 'text',
                'conditional_logic' => [
                    [
                        [
                            'field' => 'field_logo_type',
                            'operator' => '==',
                            'value' => 'text',
                        ],
                    ],
                ],
                'default_value' => 'Company Name',
                'wrapper' => [
                    'width' => '75',
                ],
            ],
            [
                'key' => 'field_logo_image',
                'label' => __('Logo Image', 'dockspace'),
                'name' => 'logo_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'wrapper' => [
                    'width' => '50',
                ],
                'conditional_logic' => [
                    [
                        [
                            'field' => 'field_logo_type',
                            'operator' => '==',
                            'value' => 'image',
                        ],
                    ],
                ],
            ],
            [
                'key' => 'field_logo_height',
                'label' => __('Logo Height (px)', 'dockspace'),
                'name' => 'logo_height',
                'type' => 'number',
                'append' => 'px',
                'default_value' => 40,
                'min' => 20,
                'max' => 150,
                'wrapper' => [
                    'width' => '25',
                ],
                'conditional_logic' => [
                    [
                        [
                            'field' => 'field_logo_type',
                            'operator' => '==',
                            'value' => 'image',
                        ],
                    ],
                ],
            ],

            // Message: Header Options
            [
                'key' => 'field_msg_header_options',
                'label' => __('Header Configuration', 'dockspace'),
                'name' => '',
                'type' => 'message',
            ],
            [
                'key' => 'field_header_sticky',
                'label' => __('Sticky Header', 'dockspace'),
                'name' => 'header_sticky',
                'type' => 'true_false',
                'ui' => 1,
                'wrapper' => [
                    'width' => '50',
                ],
            ],
            [
                'key' => 'field_header_transparent',
                'label' => __('Transparent Header', 'dockspace'),
                'instructions' => __('Only applies when Hero module is at the top.', 'dockspace'),
                'name' => 'header_transparent',
                'type' => 'true_false',
                'ui' => 1,
                'wrapper' => [
                    'width' => '50',
                ],
                'conditional_logic' => [
                    [
                        [
                            'field' => 'field_header_sticky',
                            'operator' => '==',
                            'value' => '1',
                        ],
                    ],
                ],
            ],
            
            // HEADER BUILDER COLUMNS
            [
                'key' => 'field_msg_header_builder',
                'label' => __('Header Builder', 'dockspace'),
                'name' => '',
                'type' => 'message',
                'message' => __('Define the content for the Left, Center, and Right areas of the header.', 'dockspace'),
            ],

            // LEFT COLUMN
            [
                'key' => 'field_header_left_col',
                'label' => __('Left Column', 'dockspace'),
                'name' => 'header_left',
                'type' => 'flexible_content',
                'button_label' => __('Add Element', 'dockspace'),
                'layouts' => $header_modules = [
                    'layout_h_logo' => [
                        'key' => 'layout_h_logo',
                        'name' => 'logo',
                        'label' => __('Logo', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [], // Uses global logo settings
                    ],
                    'layout_h_nav' => [
                        'key' => 'layout_h_nav',
                        'name' => 'navigation',
                        'label' => __('Navigation Menu', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_h_nav_width',
                                'label' => __('Width Behavior', 'dockspace'),
                                'name' => 'width_behavior',
                                'type' => 'select',
                                'choices' => [
                                    'auto' => __('Auto (Content Width)', 'dockspace'),
                                    'full' => __('Full Width (Fill Space)', 'dockspace'),
                                ],
                                'default_value' => 'auto',
                            ],
                        ],
                    ],
                    'layout_h_cta' => [
                        'key' => 'layout_h_cta',
                        'name' => 'cta',
                        'label' => __('Button / CTA', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [
                           [
                                'key' => 'field_h_cta_label',
                                'label' => 'Label',
                                'name' => 'label',
                                'type' => 'text',
                                'default_value' => 'Get Started',
                           ],
                           [
                                'key' => 'field_h_cta_link',
                                'label' => 'Link',
                                'name' => 'link',
                                'type' => 'url',
                           ],
                           [
                                'key' => 'field_h_cta_style',
                                'label' => 'Style',
                                'name' => 'style',
                                'type' => 'select',
                                'choices' => ['primary' => 'Primary (Filled)', 'outline' => 'Outline'],
                                'default_value' => 'primary',
                           ]
                        ],
                    ],
                    'layout_h_search' => [
                        'key' => 'layout_h_search',
                        'name' => 'search',
                        'label' => __('Search Icon', 'dockspace'),
                        'display' => 'block',
                        'sub_fields' => [],
                    ],
                ],
                'wrapper' => ['width' => '33'],
            ],

            // CENTER COLUMN
            [
                'key' => 'field_header_center_col',
                'label' => __('Center Column', 'dockspace'),
                'name' => 'header_center',
                'type' => 'flexible_content',
                'button_label' => __('Add Element', 'dockspace'),
                'layouts' => $header_modules, // Reuse layouts
                'wrapper' => ['width' => '33'],
            ],

            // RIGHT COLUMN
            [
                'key' => 'field_header_right_col',
                'label' => __('Right Column', 'dockspace'),
                'name' => 'header_right',
                'type' => 'flexible_content',
                'button_label' => __('Add Element', 'dockspace'),
                'layouts' => $header_modules, // Reuse layouts
                'wrapper' => ['width' => '33'],
            ],

            // TAB: Farben
            [
                'key' => 'field_tab_colors',
                'label' => __('Colors', 'dockspace'),
                'type' => 'tab',
            ],
            [
                'key' => 'field_color_primary',
                'label' => __('Primary Color (Text / Dark)', 'dockspace'),
                'name' => 'color_primary',
                'type' => 'color_picker',
                'default_value' => '#333333',
            ],
            [
                'key' => 'field_color_secondary',
                'label' => __('Secondary Color (Background / Light)', 'dockspace'),
                'name' => 'color_secondary',
                'type' => 'color_picker',
                'default_value' => '#f5f5f5',
            ],
            [
                'key' => 'field_color_accent',
                'label' => __('Accent Color (Highlights / Links)', 'dockspace'),
                'name' => 'color_accent',
                'type' => 'color_picker',
                'default_value' => '#0073aa',
            ],
            
            // TAB: Typografie
            [
                'key' => 'field_tab_typography',
                'label' => __('Typography', 'dockspace'),
                'type' => 'tab',
            ],
            
            // Global Typography Settings
            [
                'key' => 'field_msg_typography_global',
                'label' => __('Global Scale', 'dockspace'),
                'name' => '',
                'type' => 'message',
            ],
            [
                'key' => 'field_font_size_base',
                'label' => __('Base Font Size', 'dockspace'),
                'instructions' => __('Sets the root font size. All other sizes scale relative to this.', 'dockspace'),
                'name' => 'font_size_base',
                'type' => 'select',
                'choices' => [
                    '14px' => '14px (Compact)',
                    '15px' => '15px',
                    '16px' => '16px (Standard)',
                    '17px' => '17px',
                    '18px' => '18px (Large)',
                ],
                'default_value' => '16px',
                'wrapper' => ['width' => '50'],
            ],
            [
                'key' => 'field_line_height_scale',
                'label' => __('Line Height Strength', 'dockspace'),
                'instructions' => __('Density of body text.', 'dockspace'),
                'name' => 'line_height_scale',
                'type' => 'select',
                'choices' => [
                    '1.4' => __('Tight (1.4)', 'dockspace'),
                    '1.6' => __('Normal (1.6)', 'dockspace'),
                    '1.8' => __('Loose (1.8)', 'dockspace'),
                ],
                'default_value' => '1.6',
                'wrapper' => ['width' => '50'],
            ],
            
            // ===========================================
            // COLUMN 1: HEADINGS (Left)
            // ===========================================
            [
                'key' => 'field_group_typography_heading',
                'label' => __('Headings', 'dockspace'),
                'name' => 'typography_heading',
                'type' => 'group',
                'layout' => 'block',
                'wrapper' => [
                    'width' => '50',
                ],
                'sub_fields' => [
                    [
                        'key' => 'field_heading_font_source',
                        'label' => __('Heading Font Source', 'dockspace'),
                        'name' => 'heading_font_source',
                        'type' => 'select',
                        'choices' => [
                            'google' => __('Google Font', 'dockspace'),
                            'custom' => __('Custom / Manual', 'dockspace'),
                        ],
                        'default_value' => 'google',
                    ],
                    // Heading Google Font
                    [
                        'key' => 'field_heading_font_google_name',
                        'label' => __('Heading Font Name (Google)', 'dockspace'),
                        'name' => 'heading_font_google_name',
                        'type' => 'text',
                        'instructions' => __('Exact name (e.g. "Montserrat").', 'dockspace'),
                        'default_value' => 'Montserrat',
                        'wrapper' => [
                            'class' => 'acf-google-font-name',
                        ],
                        'conditional_logic' => [
                            [
                                [
                                    'field' => 'field_heading_font_source',
                                    'operator' => '==',
                                    'value' => 'google',
                                ],
                            ],
                        ],
                    ],
                    [
                        'key' => 'field_heading_font_google_weights',
                        'label' => __('Heading Font Weights', 'dockspace'),
                        'name' => 'heading_font_google_weights',
                        'type' => 'text',
                        'instructions' => __('Desired weights (e.g. 700;800).', 'dockspace'),
                        'default_value' => '700',
                        'wrapper' => [
                            'class' => 'acf-google-font-weights',
                        ],
                        'conditional_logic' => [
                            [
                                [
                                    'field' => 'field_heading_font_source',
                                    'operator' => '==',
                                    'value' => 'google',
                                ],
                            ],
                        ],
                    ],
                    // Heading Custom Font
                    [
                        'key' => 'field_heading_font_custom_name',
                        'label' => __('Heading CSS Font-Family', 'dockspace'),
                        'name' => 'heading_font_custom_name',
                        'type' => 'text',
                        'instructions' => __('CSS value (e.g. "My Heading Font", serif).', 'dockspace'),
                        'conditional_logic' => [
                            [
                                [
                                    'field' => 'field_heading_font_source',
                                    'operator' => '==',
                                    'value' => 'custom',
                                ],
                            ],
                        ],
                    ],
                    [
                        'key' => 'field_heading_font_custom_embed',
                        'label' => __('Heading Font Embed Code', 'dockspace'),
                        'name' => 'heading_font_custom_embed',
                        'type' => 'textarea',
                        'instructions' => __('Link tag or @font-face CSS.', 'dockspace'),
                        'rows' => 3,
                        'conditional_logic' => [
                            [
                                [
                                    'field' => 'field_heading_font_source',
                                    'operator' => '==',
                                    'value' => 'custom',
                                ],
                            ],
                        ],
                    ],
                ],
            ],

            // ===========================================
            // COLUMN 2: BODY TEXT (Right)
            // ===========================================
            [
                'key' => 'field_group_typography_body',
                'label' => __('Body Text', 'dockspace'),
                'name' => 'typography_body',
                'type' => 'group',
                'layout' => 'block',
                'wrapper' => [
                    'width' => '50',
                ],
                'sub_fields' => [
                    [
                        'key' => 'field_font_source',
                        'label' => __('Body Font Source', 'dockspace'),
                        'name' => 'font_source',
                        'type' => 'select',
                        'choices' => [
                            'google' => __('Google Font', 'dockspace'),
                            'custom' => __('Custom / Manual', 'dockspace'),
                        ],
                        'default_value' => 'google',
                    ],
                    // Body Google Font
                    [
                        'key' => 'field_font_google_name',
                        'label' => __('Body Font Name (Google)', 'dockspace'),
                        'name' => 'font_google_name',
                        'type' => 'text',
                        'instructions' => __('Exact name (e.g. "Open Sans").', 'dockspace'),
                        'default_value' => 'Open Sans',
                        'wrapper' => [
                            'class' => 'acf-google-font-name',
                        ],
                        'conditional_logic' => [
                            [
                                [
                                    'field' => 'field_font_source',
                                    'operator' => '==',
                                    'value' => 'google',
                                ],
                            ],
                        ],
                    ],
                    [
                        'key' => 'field_font_google_weights',
                        'label' => __('Body Font Weights', 'dockspace'),
                        'name' => 'font_google_weights',
                        'type' => 'text',
                        'instructions' => __('Desired weights (e.g. 400;600;700).', 'dockspace'),
                        'default_value' => '400;600;700',
                        'wrapper' => [
                            'class' => 'acf-google-font-weights',
                        ],
                        'conditional_logic' => [
                            [
                                [
                                    'field' => 'field_font_source',
                                    'operator' => '==',
                                    'value' => 'google',
                                ],
                            ],
                        ],
                    ],
                    // Body Custom Font
                    [
                        'key' => 'field_font_custom_name',
                        'label' => __('Body CSS Font-Family', 'dockspace'),
                        'name' => 'font_custom_name',
                        'type' => 'text',
                        'instructions' => __('CSS value (e.g. "My Custom Font", sans-serif).', 'dockspace'),
                        'conditional_logic' => [
                            [
                                [
                                    'field' => 'field_font_source',
                                    'operator' => '==',
                                    'value' => 'custom',
                                ],
                            ],
                        ],
                    ],
                    [
                        'key' => 'field_font_custom_embed',
                        'label' => __('Body Font Embed Code', 'dockspace'),
                        'name' => 'font_custom_embed',
                        'type' => 'textarea',
                        'instructions' => __('Link tag or @font-face CSS.', 'dockspace'),
                        'rows' => 3,
                        'conditional_logic' => [
                            [
                                [
                                    'field' => 'field_font_source',
                                    'operator' => '==',
                                    'value' => 'custom',
                                ],
                            ],
                        ],
                    ],
                ],
            ],

            // TAB: Design & Layout
            [
                'key' => 'field_tab_design',
                'label' => __('Design & Layout', 'dockspace'),
                'type' => 'tab',
            ],
            
            // Buttons
            [
                'key' => 'field_msg_buttons',
                'label' => __('Button Styles', 'dockspace'),
                'name' => '',
                'type' => 'message',
            ],
            [
                'key' => 'field_button_radius',
                'label' => __('Button Radius', 'dockspace'),
                'name' => 'button_radius',
                'type' => 'select',
                'choices' => [
                    '0px' => __('Square', 'dockspace'),
                    '6px' => __('Rounded', 'dockspace'),
                    '9999px' => __('Pill / Capsule', 'dockspace'),
                ],
                'default_value' => '6px',
                'wrapper' => ['width' => '33'],
            ],
            [
                'key' => 'field_button_style',
                'label' => __('Button Style', 'dockspace'),
                'name' => 'button_style',
                'type' => 'select',
                'choices' => [
                    'flat' => __('Flat (Solid Color)', 'dockspace'),
                    'gradient' => __('Gradient', 'dockspace'),
                    'outline' => __('Outline', 'dockspace'),
                ],
                'default_value' => 'flat',
                'wrapper' => ['width' => '33'],
            ],
            [
                'key' => 'field_button_shadow',
                'label' => __('Button Shadow', 'dockspace'),
                'name' => 'button_shadow',
                'type' => 'select',
                'choices' => [
                    'none' => __('None', 'dockspace'),
                    'small' => __('Soft / Small', 'dockspace'),
                    'medium' => __('Medium', 'dockspace'),
                    'large' => __('Hard / Large', 'dockspace'),
                ],
                'default_value' => 'small',
                'wrapper' => ['width' => '33'],
            ],

            // Layout
            [
                'key' => 'field_msg_layout',
                'label' => __('Layout & Animations', 'dockspace'),
                'name' => '',
                'type' => 'message',
            ],
            [
                'key' => 'field_page_transitions',
                'label' => __('Page Transitions', 'dockspace'),
                'instructions' => __('Enable fade-in effect on page load.', 'dockspace'),
                'name' => 'page_transitions',
                'type' => 'true_false',
                'ui' => 1,
            ],
            [
                'key' => 'field_container_width_narrow',
                'label' => __('Narrow Container', 'dockspace'),
                'name' => 'container_width_narrow',
                'type' => 'number',
                'append' => 'px',
                'default_value' => 768,
                'wrapper' => ['width' => '50'],
            ],
            [
                'key' => 'field_container_width_wide',
                'label' => __('Wide Container', 'dockspace'),
                'name' => 'container_width_wide',
                'type' => 'number',
                'append' => 'px',
                'default_value' => 1280,
                'wrapper' => ['width' => '50'],
            ],

            [
                'key' => 'field_image_rounded_corners',
                'label' => __('Rounded Corners for Images', 'dockspace'),
                'instructions' => __('Applies rounded corners to content images in modules.', 'dockspace'),
                'name' => 'image_rounded_corners',
                'type' => 'true_false',
                'default_value' => 1,
                'ui' => 1,
            ],

            // TAB: Footer
            // TAB: Footer
            [
                'key' => 'field_tab_footer',
                'label' => __('Footer', 'dockspace'),
                'type' => 'tab',
            ],
            
            // Layout Settings
            [
                'key' => 'field_msg_footer_layout',
                'label' => __('Layout', 'dockspace'),
                'name' => '',
                'type' => 'message',
            ],
            [
                'key' => 'field_footer_layout',
                'label' => __('Footer Columns', 'dockspace'),
                'name' => 'footer_layout',
                'type' => 'select',
                'choices' => [
                    '4' => '4 Columns (Brand, Nav, Links, Newsletter)',
                    '3' => '3 Columns (Brand, Nav, Newsletter)',
                    '2' => '2 Columns (Brand, Nav+Newsletter)',
                ],
                'default_value' => '4',
                'wrapper' => ['width' => '50'],
            ],

            // Content Settings
            [
                'key' => 'field_msg_footer_content',
                'label' => __('Content', 'dockspace'),
                'name' => '',
                'type' => 'message',
            ],
            [
                'key' => 'field_footer_brand_text',
                'label' => __('Brand / About Text', 'dockspace'),
                'name' => 'footer_brand_text',
                'type' => 'textarea',
                'instructions' => __('Short description displayed in the first column.', 'dockspace'),
                'rows' => 3,
            ],
            [
                'key' => 'field_footer_copyright',
                'label' => __('Copyright Text', 'dockspace'),
                'name' => 'footer_copyright',
                'type' => 'text',
                'instructions' => __('Use {year} for current year', 'dockspace'),
                'default_value' => '© company {year}',
            ],
            [
                'key' => 'field_footer_social',
                'label' => __('Social Media Links', 'dockspace'),
                'name' => 'footer_social',
                'type' => 'repeater',
                'button_label' => __('Add Network', 'dockspace'),
                'sub_fields' => [
                    [
                        'key' => 'field_social_network',
                        'label' => __('Network', 'dockspace'),
                        'name' => 'network',
                        'type' => 'select',
                        'choices' => [
                            'instagram' => 'Instagram',
                            'facebook' => 'Facebook',
                            'linkedin' => 'LinkedIn',
                            'youtube' => 'YouTube',
                            'twitter' => 'X (Twitter)',
                        ],
                    ],
                    [
                        'key' => 'field_social_url',
                        'label' => 'URL',
                        'name' => 'url',
                        'type' => 'url',
                    ],
                ]
            ],

            // Newsletter Settings
            [
                'key' => 'field_msg_footer_newsletter',
                'label' => __('Newsletter', 'dockspace'),
                'name' => '',
                'type' => 'message',
            ],
            [
                'key' => 'field_footer_newsletter_enable',
                'label' => __('Enable Newsletter', 'dockspace'),
                'name' => 'footer_newsletter_enable',
                'type' => 'true_false',
                'ui' => 1,
            ],
            [
                'key' => 'field_footer_newsletter_title',
                'label' => __('Newsletter Title', 'dockspace'),
                'name' => 'footer_newsletter_title',
                'type' => 'text',
                'default_value' => 'Keep in touch',
                'conditional_logic' => [
                    [[ 'field' => 'field_footer_newsletter_enable', 'operator' => '==', 'value' => '1' ]]
                ],
            ],
            [
                'key' => 'field_footer_newsletter_text',
                'label' => __('Newsletter Intro', 'dockspace'),
                'name' => 'footer_newsletter_text',
                'type' => 'textarea',
                'rows' => 2,
                'conditional_logic' => [
                    [[ 'field' => 'field_footer_newsletter_enable', 'operator' => '==', 'value' => '1' ]]
                ],
            ],
            [
                'key' => 'field_footer_newsletter_shortcode',
                'label' => __('Form Shortcode', 'dockspace'),
                'name' => 'footer_newsletter_shortcode',
                'type' => 'text',
                'placeholder' => '[gravityform id="1"]',
                'conditional_logic' => [
                    [[ 'field' => 'field_footer_newsletter_enable', 'operator' => '==', 'value' => '1' ]]
                ],
            ],
        ],
        'location' => [
            [
                [
                    'param' => 'options_page',
                    'operator' => '==',
                    'value' => 'theme-settings',
                ],
            ],
        ],
        'active' => true,
        'menu_order' => 1,
    ]);
});
