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
        'title' => 'Seiten-Module',
        'fields' => [
            [
                'key' => 'field_modules',
                'label' => 'Module',
                'name' => 'modules',
                'type' => 'flexible_content',
                'instructions' => 'Füge Module hinzu und ordne sie nach Belieben an.',
                'required' => 0,
                'layouts' => [
                    
                    // ===========================================
                    // HERO MODULE
                    // ===========================================
                    'layout_hero' => [
                        'key' => 'layout_hero',
                        'name' => 'hero',
                        'label' => 'Hero Section',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_hero_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_hero_media_type',
                                'label' => 'Medientyp',
                                'name' => 'media_type',
                                'type' => 'button_group',
                                'choices' => [
                                    'image' => 'Bild',
                                    'video' => 'Video',
                                ],
                                'default_value' => 'image',
                            ],
                            [
                                'key' => 'field_hero_image',
                                'label' => 'Hintergrundbild',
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
                                'label' => 'Hintergrundvideo',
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
                                'label' => 'Overlay Text',
                                'name' => 'overlay_text',
                                'type' => 'textarea',
                                'instructions' => 'Jede Zeile wird separat dargestellt',
                                'rows' => 3,
                            ],
                            [
                                'key' => 'field_hero_tab_settings',
                                'label' => 'Einstellungen',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_hero_height',
                                'label' => 'Höhe',
                                'name' => 'height',
                                'type' => 'select',
                                'choices' => [
                                    'small' => 'Klein (50vh)',
                                    'medium' => 'Mittel (70vh)',
                                    'large' => 'Groß (100vh)',
                                ],
                                'default_value' => 'medium',
                            ],
                            [
                                'key' => 'field_hero_overlay_opacity',
                                'label' => 'Overlay Transparenz',
                                'name' => 'overlay_opacity',
                                'type' => 'range',
                                'min' => 0,
                                'max' => 100,
                                'default_value' => 30,
                            ],
                            [
                                'key' => 'field_hero_text_color',
                                'label' => 'Textfarbe',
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
                        'label' => 'Text mit Bild',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_ti_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_ti_headline',
                                'label' => 'Überschrift',
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_ti_content',
                                'label' => 'Inhalt',
                                'name' => 'content',
                                'type' => 'wysiwyg',
                                'media_upload' => 0,
                                'toolbar' => 'basic',
                            ],
                            [
                                'key' => 'field_ti_button',
                                'label' => 'Button',
                                'name' => 'button',
                                'type' => 'link',
                            ],
                            [
                                'key' => 'field_ti_image',
                                'label' => 'Bild',
                                'name' => 'image',
                                'type' => 'image',
                                'return_format' => 'array',
                                'preview_size' => 'medium',
                            ],
                            [
                                'key' => 'field_ti_tab_settings',
                                'label' => 'Einstellungen',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_ti_layout',
                                'label' => 'Layout',
                                'name' => 'layout',
                                'type' => 'button_group',
                                'choices' => [
                                    'text_left' => 'Text links / Bild rechts',
                                    'text_right' => 'Text rechts / Bild links',
                                ],
                                'default_value' => 'text_left',
                            ],
                            [
                                'key' => 'field_ti_background',
                                'label' => 'Hintergrundfarbe',
                                'name' => 'background',
                                'type' => 'select',
                                'choices' => [
                                    'white' => 'Weiß',
                                    'light' => 'Hellgrau',
                                    'dark' => 'Dunkel',
                                ],
                                'default_value' => 'white',
                            ],
                            [
                                'key' => 'field_ti_image_ratio',
                                'label' => 'Bildformat',
                                'name' => 'image_ratio',
                                'type' => 'select',
                                'choices' => [
                                    '4/3' => '4:3 (Standard)',
                                    '16/9' => '16:9',
                                    '1/1' => '1:1 (Quadrat)',
                                    'auto' => 'Original',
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
                        'label' => 'Banner / Zitat',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_bq_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_bq_quote',
                                'label' => 'Zitat / Text',
                                'name' => 'quote',
                                'type' => 'textarea',
                                'rows' => 3,
                            ],
                            [
                                'key' => 'field_bq_subline',
                                'label' => 'Unterzeile',
                                'name' => 'subline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_bq_background_image',
                                'label' => 'Hintergrundbild',
                                'name' => 'background_image',
                                'type' => 'image',
                                'return_format' => 'array',
                            ],
                            [
                                'key' => 'field_bq_tab_settings',
                                'label' => 'Einstellungen',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_bq_height',
                                'label' => 'Höhe',
                                'name' => 'height',
                                'type' => 'select',
                                'choices' => [
                                    'small' => 'Klein (40vh)',
                                    'medium' => 'Mittel (50vh)',
                                    'large' => 'Groß (70vh)',
                                ],
                                'default_value' => 'medium',
                            ],
                            [
                                'key' => 'field_bq_overlay_opacity',
                                'label' => 'Overlay Transparenz',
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
                        'label' => 'Bildergalerie',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_gal_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_gal_headline',
                                'label' => 'Überschrift',
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_gal_images',
                                'label' => 'Bilder',
                                'name' => 'images',
                                'type' => 'gallery',
                                'return_format' => 'array',
                                'preview_size' => 'medium',
                                'library' => 'all',
                            ],
                            [
                                'key' => 'field_gal_tab_settings',
                                'label' => 'Einstellungen',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_gal_layout',
                                'label' => 'Layout',
                                'name' => 'layout',
                                'type' => 'select',
                                'choices' => [
                                    'masonry' => 'Masonry',
                                    'grid' => 'Gleichmäßiges Raster',
                                    'slider' => 'Slider',
                                ],
                                'default_value' => 'masonry',
                            ],
                            [
                                'key' => 'field_gal_columns',
                                'label' => 'Spalten (Desktop)',
                                'name' => 'columns',
                                'type' => 'select',
                                'choices' => [
                                    '2' => '2 Spalten',
                                    '3' => '3 Spalten',
                                    '4' => '4 Spalten',
                                ],
                                'default_value' => '4',
                            ],
                            [
                                'key' => 'field_gal_lightbox',
                                'label' => 'Lightbox aktivieren',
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
                        'label' => 'Karte & Anfahrt',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_map_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_map_headline',
                                'label' => 'Überschrift',
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_map_embed_code',
                                'label' => 'Google Maps Embed Code',
                                'name' => 'embed_code',
                                'type' => 'textarea',
                                'instructions' => 'Füge hier den iframe-Code von Google Maps ein',
                                'rows' => 4,
                            ],
                            [
                                'key' => 'field_map_info_items',
                                'label' => 'Info-Bereiche',
                                'name' => 'info_items',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'button_label' => 'Info hinzufügen',
                                'sub_fields' => [
                                    [
                                        'key' => 'field_map_info_icon',
                                        'label' => 'Icon',
                                        'name' => 'icon',
                                        'type' => 'select',
                                        'choices' => [
                                            'location' => 'Standort',
                                            'car' => 'Auto',
                                            'train' => 'Öffentlich',
                                            'bike' => 'Fahrrad',
                                            'phone' => 'Telefon',
                                            'mail' => 'E-Mail',
                                        ],
                                    ],
                                    [
                                        'key' => 'field_map_info_title',
                                        'label' => 'Titel',
                                        'name' => 'title',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_map_info_content',
                                        'label' => 'Inhalt',
                                        'name' => 'content',
                                        'type' => 'wysiwyg',
                                        'toolbar' => 'basic',
                                        'media_upload' => 0,
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_map_tab_settings',
                                'label' => 'Einstellungen',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_map_style',
                                'label' => 'Kartenstil',
                                'name' => 'map_style',
                                'type' => 'select',
                                'choices' => [
                                    'default' => 'Standard',
                                    'grayscale' => 'Graustufen',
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
                        'label' => 'Zahlen & Fakten',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_stats_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_stats_headline',
                                'label' => 'Überschrift',
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_stats_items',
                                'label' => 'Statistiken',
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'table',
                                'button_label' => 'Statistik hinzufügen',
                                'max' => 6,
                                'sub_fields' => [
                                    [
                                        'key' => 'field_stats_value',
                                        'label' => 'Wert',
                                        'name' => 'value',
                                        'type' => 'text',
                                        'instructions' => 'z.B. 2011, 25+, 2.500 m²',
                                    ],
                                    [
                                        'key' => 'field_stats_label',
                                        'label' => 'Beschriftung',
                                        'name' => 'label',
                                        'type' => 'text',
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_stats_tab_settings',
                                'label' => 'Einstellungen',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_stats_background',
                                'label' => 'Hintergrund',
                                'name' => 'background',
                                'type' => 'select',
                                'choices' => [
                                    'dark' => 'Dunkel',
                                    'light' => 'Hell',
                                    'primary' => 'Primärfarbe',
                                ],
                                'default_value' => 'dark',
                            ],
                            [
                                'key' => 'field_stats_animate',
                                'label' => 'Counter Animation',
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
                        'label' => 'Testimonials',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_test_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_test_headline',
                                'label' => 'Überschrift',
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_test_items',
                                'label' => 'Testimonials',
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'button_label' => 'Testimonial hinzufügen',
                                'sub_fields' => [
                                    [
                                        'key' => 'field_test_avatar',
                                        'label' => 'Foto',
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
                                        'label' => 'Position / Firma',
                                        'name' => 'position',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_test_quote',
                                        'label' => 'Zitat',
                                        'name' => 'quote',
                                        'type' => 'textarea',
                                        'rows' => 3,
                                    ],
                                    [
                                        'key' => 'field_test_rating',
                                        'label' => 'Bewertung (Sterne)',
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
                                'label' => 'Einstellungen',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_test_layout',
                                'label' => 'Layout',
                                'name' => 'layout',
                                'type' => 'select',
                                'choices' => [
                                    'grid' => 'Raster',
                                    'slider' => 'Slider',
                                ],
                                'default_value' => 'grid',
                            ],
                            [
                                'key' => 'field_test_show_rating',
                                'label' => 'Sterne anzeigen',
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
                        'label' => 'Timeline / Geschichte',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_tl_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_tl_headline',
                                'label' => 'Überschrift',
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_tl_items',
                                'label' => 'Timeline Einträge',
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'button_label' => 'Eintrag hinzufügen',
                                'sub_fields' => [
                                    [
                                        'key' => 'field_tl_year',
                                        'label' => 'Jahr / Datum',
                                        'name' => 'year',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_tl_title',
                                        'label' => 'Titel',
                                        'name' => 'title',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_tl_content',
                                        'label' => 'Beschreibung',
                                        'name' => 'content',
                                        'type' => 'textarea',
                                        'rows' => 3,
                                    ],
                                    [
                                        'key' => 'field_tl_image',
                                        'label' => 'Bild',
                                        'name' => 'image',
                                        'type' => 'image',
                                        'return_format' => 'array',
                                        'preview_size' => 'thumbnail',
                                    ],
                                    [
                                        'key' => 'field_tl_highlight',
                                        'label' => 'Hervorheben',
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
                        'label' => 'FAQ / Häufige Fragen',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_faq_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_faq_headline',
                                'label' => 'Überschrift',
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_faq_items',
                                'label' => 'Fragen & Antworten',
                                'name' => 'items',
                                'type' => 'repeater',
                                'layout' => 'block',
                                'button_label' => 'Frage hinzufügen',
                                'sub_fields' => [
                                    [
                                        'key' => 'field_faq_question',
                                        'label' => 'Frage',
                                        'name' => 'question',
                                        'type' => 'text',
                                    ],
                                    [
                                        'key' => 'field_faq_answer',
                                        'label' => 'Antwort',
                                        'name' => 'answer',
                                        'type' => 'wysiwyg',
                                        'toolbar' => 'basic',
                                        'media_upload' => 0,
                                    ],
                                ],
                            ],
                            [
                                'key' => 'field_faq_tab_settings',
                                'label' => 'Einstellungen',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_faq_allow_multiple',
                                'label' => 'Mehrere gleichzeitig öffnen',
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
                        'label' => 'Kontaktformular',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_cf_tab_content',
                                'label' => 'Inhalt',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_cf_headline',
                                'label' => 'Überschrift',
                                'name' => 'headline',
                                'type' => 'text',
                            ],
                            [
                                'key' => 'field_cf_intro',
                                'label' => 'Einleitungstext',
                                'name' => 'intro',
                                'type' => 'textarea',
                                'rows' => 2,
                            ],
                            [
                                'key' => 'field_cf_form_shortcode',
                                'label' => 'Formular Shortcode',
                                'name' => 'form_shortcode',
                                'type' => 'text',
                                'instructions' => 'z.B. [contact-form-7 id="123"] oder [gravityform id="1"]',
                            ],
                            [
                                'key' => 'field_cf_tab_settings',
                                'label' => 'Einstellungen',
                                'type' => 'tab',
                            ],
                            [
                                'key' => 'field_cf_width',
                                'label' => 'Breite',
                                'name' => 'width',
                                'type' => 'select',
                                'choices' => [
                                    'narrow' => 'Schmal (max-w-3xl)',
                                    'normal' => 'Normal (max-w-5xl)',
                                    'wide' => 'Breit (max-w-7xl)',
                                ],
                                'default_value' => 'narrow',
                            ],
                            [
                                'key' => 'field_cf_subject_options',
                                'label' => 'Betreff-Optionen (falls kein Shortcode)',
                                'name' => 'subject_options',
                                'type' => 'textarea',
                                'instructions' => 'Eine Option pro Zeile',
                                'rows' => 5,
                            ],
                            [
                                'key' => 'field_cf_email_recipient',
                                'label' => 'E-Mail Empfänger',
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
                        'label' => 'Trenner',
                        'display' => 'block',
                        'sub_fields' => [
                            [
                                'key' => 'field_div_style',
                                'label' => 'Stil',
                                'name' => 'style',
                                'type' => 'select',
                                'choices' => [
                                    'line' => 'Linie',
                                    'space' => 'Nur Abstand',
                                    'dots' => 'Punkte',
                                ],
                                'default_value' => 'line',
                            ],
                            [
                                'key' => 'field_div_size',
                                'label' => 'Abstand',
                                'name' => 'size',
                                'type' => 'select',
                                'choices' => [
                                    'small' => 'Klein',
                                    'medium' => 'Mittel',
                                    'large' => 'Groß',
                                ],
                                'default_value' => 'small',
                            ],
                        ],
                    ],
                    
                ],
                'button_label' => 'Modul hinzufügen',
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
        'title' => 'Globale Einstellungen',
        'fields' => [
            // TAB: Identität / Header
            [
                'key' => 'field_tab_identity',
                'label' => 'Identität & Header',
                'type' => 'tab',
            ],
            [
                'key' => 'field_logo_type',
                'label' => 'Logo Typ',
                'name' => 'logo_type',
                'type' => 'button_group',
                'choices' => [
                    'text' => 'Text',
                    'image' => 'Bild / Logo',
                ],
                'default_value' => 'text',
            ],
            [
                'key' => 'field_company_name',
                'label' => 'Firmenname (Text Logo)',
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
            ],
            [
                'key' => 'field_logo_image',
                'label' => 'Logo Bild',
                'name' => 'logo_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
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
                'label' => 'Logo Höhe (px)',
                'name' => 'logo_height',
                'type' => 'number',
                'append' => 'px',
                'default_value' => 40,
                'min' => 20,
                'max' => 150,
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

            // TAB: Farben
            [
                'key' => 'field_tab_colors',
                'label' => 'Farben',
                'type' => 'tab',
            ],
            [
                'key' => 'field_color_primary',
                'label' => 'Primärfarbe (Text / Dunkel)',
                'name' => 'color_primary',
                'type' => 'color_picker',
                'default_value' => '#333333',
            ],
            [
                'key' => 'field_color_secondary',
                'label' => 'Sekundärfarbe (Hintergrund / Hell)',
                'name' => 'color_secondary',
                'type' => 'color_picker',
                'default_value' => '#f5f5f5',
            ],
            
            // TAB: Typografie
            [
                'key' => 'field_tab_typography',
                'label' => 'Typografie',
                'type' => 'tab',
            ],
            [
                'key' => 'field_font_source',
                'label' => 'Schriftart-Quelle',
                'name' => 'font_source',
                'type' => 'select',
                'choices' => [
                    'google' => 'Google Font',
                    'custom' => 'Custom / Manuell',
                ],
                'default_value' => 'google',
            ],
            
            // Google Font Fields
            [
                'key' => 'field_font_google_name',
                'label' => 'Google Font Name',
                'name' => 'font_google_name',
                'type' => 'text',
                'instructions' => 'Exakter Name der Schriftart bei Google Fonts (z.B. "Open Sans" oder "Roboto").',
                'default_value' => 'Open Sans',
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
                'label' => 'Schriftschnitte (Weights)',
                'name' => 'font_google_weights',
                'type' => 'text',
                'instructions' => 'Gewünschte Schnitte mit Strichpunkt getrennt (z.B. 400;600;700). <br>Standard für Regular ist 400, Bold ist 700.',
                'default_value' => '400;600;700',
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

            // Custom Font Fields
            [
                'key' => 'field_font_custom_name',
                'label' => 'CSS Font-Family Name',
                'name' => 'font_custom_name',
                'type' => 'text',
                'instructions' => 'Der CSS-Wert für font-family (z.B. "My Custom Font", sans-serif).',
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
                'label' => 'Eigenen Embed Code nutzen',
                'name' => 'font_custom_embed',
                'type' => 'textarea',
                'instructions' => 'Falls benötigt: <link> Tag oder @font-face CSS.',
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

            // TAB: Footer
            [
                'key' => 'field_tab_footer',
                'label' => 'Footer',
                'type' => 'tab',
            ],
            [
                'key' => 'field_footer_copyright',
                'label' => 'Copyright Text',
                'name' => 'footer_copyright',
                'type' => 'text',
                'instructions' => 'Verwende {year} für das aktuelle Jahr',
                'default_value' => '© company {year}',
            ],
            [
                'key' => 'field_footer_social',
                'label' => 'Social Media Links',
                'name' => 'footer_social',
                'type' => 'repeater',
                'button_label' => 'Netzwerk hinzufügen',
                'sub_fields' => [
                    [
                        'key' => 'field_social_network',
                        'label' => 'Netzwerk',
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
