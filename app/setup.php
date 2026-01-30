<?php

/**
 * Theme setup.
 */

namespace App;

use Illuminate\Support\Facades\Vite;

/**
 * Disable the block editor.
 */
add_filter('use_block_editor_for_post', '__return_false');

/**
 * Inject styles into the block editor.
 *
 * @return array
 */
add_filter('block_editor_settings_all', function ($settings) {
    $style = Vite::asset('resources/css/editor.css');

    $settings['styles'][] = [
        'css' => "@import url('{$style}')",
    ];

    return $settings;
});

/**
 * Inject scripts into the block editor.
 *
 * @return void
 */
add_filter('admin_head', function () {
    if (! get_current_screen()?->is_block_editor()) {
        return;
    }

    $dependencies = json_decode(Vite::content('editor.deps.json'));

    foreach ($dependencies as $dependency) {
        if (! wp_script_is($dependency)) {
            wp_enqueue_script($dependency);
        }
    }

    echo Vite::withEntryPoints([
        'resources/js/editor.js',
        'resources/css/editor.css',
    ])->toHtml();
});

/**
 * Enqueue Admin Scripts
 */
add_action('admin_enqueue_scripts', function () {
    wp_enqueue_script('dockspace-admin', Vite::asset('resources/js/admin.js'), [], null, true);

    wp_localize_script('dockspace-admin', 'DockspaceAdmin', [
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'nonce'   => wp_create_nonce('dockspace_font_check'),
    ]);
});

/**
 * Use the generated theme.json file.
 *
 * @return string
 */
add_filter('theme_file_path', function ($path, $file) {
    return $file === 'theme.json'
        ? public_path('build/assets/theme.json')
        : $path;
}, 10, 2);

/**
 * Register the initial theme setup.
 *
 * @return void
 */
add_action('after_setup_theme', function () {
    /**
     * Disable full-site editing support.
     *
     * @link https://wptavern.com/gutenberg-10-5-embeds-pdfs-adds-verse-block-color-options-and-introduces-new-patterns
     */
    remove_theme_support('block-templates');

    /**
     * Make theme available for translation.
     */
    load_theme_textdomain('dockspace', get_template_directory() . '/lang');

    /**
     * Register the navigation menus.
     *
     * @link https://developer.wordpress.org/reference/functions/register_nav_menus/
     */
    register_nav_menus([
        'header_navigation' => __('Header Menu', 'dockspace'),
        'footer_navigation' => __('Footer Menu', 'dockspace'),
    ]);

    /**
     * Disable the default block patterns.
     *
     * @link https://developer.wordpress.org/block-editor/developers/themes/theme-support/#disabling-the-default-block-patterns
     */
    remove_theme_support('core-block-patterns');

    /**
     * Enable plugins to manage the document title.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#title-tag
     */
    add_theme_support('title-tag');

    /**
     * Enable post thumbnail support.
     *
     * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
     */
    add_theme_support('post-thumbnails');

    /**
     * Enable responsive embed support.
     *
     * @link https://developer.wordpress.org/block-editor/how-to-guides/themes/theme-support/#responsive-embedded-content
     */
    add_theme_support('responsive-embeds');

    /**
     * Enable HTML5 markup support.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#html5
     */
    add_theme_support('html5', [
        'caption',
        'comment-form',
        'comment-list',
        'gallery',
        'search-form',
        'script',
        'style',
    ]);

    /**
     * Enable selective refresh for widgets in customizer.
     *
     * @link https://developer.wordpress.org/reference/functions/add_theme_support/#customize-selective-refresh-widgets
     */
    add_theme_support('customize-selective-refresh-widgets');
}, 20);

/**
 * Inject Dynamic Styles and Scripts from Theme Options
 */
add_action('wp_head', function () {
    if (!function_exists('get_field')) {
        return;
    }

    // 1. Typography Logic
    $body_settings = get_field('typography_body', 'option') ?: [];
    $heading_settings = get_field('typography_heading', 'option') ?: [];

    $fonts = [
        'body' => [
            'source' => $body_settings['font_source'] ?? 'google',
            'google_name' => $body_settings['font_google_name'] ?? 'Open Sans',
            'google_weights' => $body_settings['font_google_weights'] ?? '400;600;700',
            'custom_name' => $body_settings['font_custom_name'] ?? '',
            'custom_embed' => $body_settings['font_custom_embed'] ?? '',
            'fallback' => '"Open Sans", sans-serif',
        ],
        'heading' => [
            'source' => $heading_settings['heading_font_source'] ?? 'google',
            'google_name' => $heading_settings['heading_font_google_name'] ?? 'Montserrat',
            'google_weights' => $heading_settings['heading_font_google_weights'] ?? '700',
            'custom_name' => $heading_settings['heading_font_custom_name'] ?? '',
            'custom_embed' => $heading_settings['heading_font_custom_embed'] ?? '',
            'fallback' => '"Montserrat", sans-serif',
        ]
    ];

    $css_vars = [];
    $google_requests = [];

    foreach ($fonts as $key => $font) {
        $css_val = $font['fallback'];

        if ($font['source'] === 'google') {
            $name = $font['google_name'];
            $weights = $font['google_weights'];
            
            // Normalize weights
            $weights = str_replace([',', ' '], ';', $weights);
            $weights = trim($weights, ';');
            $weight_array = explode(';', $weights);

            // Collect for URL generation
            if (!isset($google_requests[$name])) {
                $google_requests[$name] = [];
            }
            $google_requests[$name] = array_merge($google_requests[$name], $weight_array);

            $css_val = '"' . $name . '", sans-serif';
        } elseif ($font['source'] === 'custom') {
            if ($font['custom_embed']) {
                echo $font['custom_embed'] . "\n";
            }
            if ($font['custom_name']) {
                $css_val = $font['custom_name'];
            }
        }
        
        $css_vars[$key] = $css_val;
    }

    // Build Google Fonts URL
    if (!empty($google_requests)) {
        $families = [];
        foreach ($google_requests as $name => $weights) {
            $unique_weights = array_unique($weights);
            sort($unique_weights);
            $weight_str = implode(';', $unique_weights);
            $url_name = str_replace(' ', '+', $name);
            $families[] = "family={$url_name}:wght@{$weight_str}";
        }
        
        $query = implode('&', $families);
        $font_url = "https://fonts.googleapis.com/css2?{$query}&display=block";
        
        echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
        echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
        echo '<link href="' . esc_url($font_url) . '" rel="stylesheet">';
    }

    // 2. Output CSS Variables
    $primary = get_field('color_primary', 'option') ?: '#333333';
    $secondary = get_field('color_secondary', 'option') ?: '#f5f5f5';

    echo "<style>:root {
        --theme-color-primary: {$primary};
        --theme-color-secondary: {$secondary};
        --theme-font-sans: {$css_vars['body']};
        --theme-font-heading: {$css_vars['heading']};
    }</style>";
}, 10);

/**
 * Register the theme sidebars.
 *
 * @return void
 */
add_action('widgets_init', function () {
    $config = [
        'before_widget' => '<section class="widget %1$s %2$s">',
        'after_widget' => '</section>',
        'before_title' => '<h3>',
        'after_title' => '</h3>',
    ];

    register_sidebar([
        'name' => __('Primary', 'dockspace'),
        'id' => 'sidebar-primary',
    ] + $config);

    register_sidebar([
        'name' => __('Footer', 'dockspace'),
        'id' => 'sidebar-footer',
    ] + $config);
});


/**
 * Register ACF Flexible Content Fields
 */
if (function_exists('acf_add_local_field_group')) {
    
    // Register Options Page
    if (function_exists('acf_add_options_page')) {
        acf_add_options_page([
            'page_title'    => __('Theme Settings', 'dockspace'),
            'menu_title'    => __('Theme Settings', 'dockspace'),
            'menu_slug'     => 'theme-settings',
            'capability'    => 'edit_theme_options',
            'redirect'      => false
        ]);
    }

    require_once get_theme_file_path('app/acf-fields.php');
}

/**
 * AJAX Handler for Font Checking proxy
 */
add_action('wp_ajax_dockspace_check_font', function() {
    // Check nonce
    if (!isset($_GET['nonce']) || !wp_verify_nonce($_GET['nonce'], 'dockspace_font_check')) {
        wp_send_json_error(['message' => 'Invalid nonce'], 403);
    }

    if (!current_user_can('edit_theme_options')) {
        wp_send_json_error(['message' => 'Unauthorized'], 403);
    }

    $slug = sanitize_text_field($_GET['slug'] ?? '');
    if (!$slug) {
        wp_send_json_error(['message' => 'No slug provided'], 400);
    }

    $response = wp_remote_get("https://gwfh.mranftl.com/api/fonts/{$slug}");

    if (is_wp_error($response)) {
        wp_send_json_error(['message' => $response->get_error_message()], 500);
    }

    $code = wp_remote_retrieve_response_code($response);
    if ($code !== 200) {
        wp_send_json_error(['message' => 'Remote API error'], $code);
    }

    $body = wp_remote_retrieve_body($response);
    $data = json_decode($body);

    wp_send_json($data);
});