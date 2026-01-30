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
                                'key' => 'field_hero_video',
                                'label' => __('Background Video', 'dockspace'),
                                'name' => 'background_video',
                                'type' => 'file',
                                'return_format' => 'array',
                                'mime_types' => 'mp4,webm',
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
                                'key' => 'field_hero_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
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
                            ],
                            [
                                'key' => 'field_hero_overlay_opacity',
                                'label' => __('Overlay Opacity', 'dockspace'),
                                'name' => 'overlay_opacity',
                                'type' => 'range',
                                'min' => 0,
                                'max' => 100,
                                'default_value' => 30,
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
                                'label' => __('Overlay Opacity', 'dockspace'),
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
                                'key' => 'field_cf_form_shortcode',
                                'label' => __('Form Shortcode', 'dockspace'),
                                'name' => 'form_shortcode',
                                'type' => 'text',
                                'instructions' => 'z.B. [contact-form-7 id="123"] oder [gravityform id="1"]',
                            ],
                            [
                                'key' => 'field_cf_tab_settings',
                                'label' => __('Settings', 'dockspace'),
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_cf_width',
                                'label' => __('Width', 'dockspace'),
                                'name' => 'width',
                                'type' => 'select',
                                'choices' => [
                                    'narrow' => __('Narrow (max-w-3xl)', 'dockspace'),
                                    'normal' => __('Normal (max-w-5xl)', 'dockspace'),
                                    'wide' => __('Wide (max-w-7xl)', 'dockspace'),
                                ],
                                'default_value' => 'narrow',
                            ],
                            [
                                'key' => 'field_cf_subject_options',
                                'label' => __('Subject Options (if no shortcode)', 'dockspace'),
                                'name' => 'subject_options',
                                'type' => 'textarea',
                                'instructions' => __('One option per line', 'dockspace'),
                                'rows' => 5,
                            ],
                            [
                                'key' => 'field_cf_email_recipient',
                                'label' => __('E-Mail Recipient', 'dockspace'),
                                'name' => 'email_recipient',
                                'type' => 'email',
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
            ],
            [
                'key' => 'field_header_transparent',
                'label' => __('Transparent Header', 'dockspace'),
                'instructions' => __('Only applies when Hero module is at the top.', 'dockspace'),
                'name' => 'header_transparent',
                'type' => 'true_false',
                'ui' => 1,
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
                        'sub_fields' => [], // Uses Default Header Menu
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
            
            // TAB: Typografie
            [
                'key' => 'field_tab_typography',
                'label' => __('Typography', 'dockspace'),
                'type' => 'tab',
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

            // TAB: Footer
            [
                'key' => 'field_tab_footer',
                'label' => __('Footer', 'dockspace'),
                'type' => 'tab',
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
