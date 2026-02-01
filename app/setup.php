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
        'footer_legal' => __('Legal Menu (Footer Bottom)', 'dockspace'),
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
/**
 * Inject Dynamic Styles and Scripts from Theme Options
 */
add_action('wp_head', function () {
    // Inject JS Variables for Frontend
    echo '<script>
        window.DockspaceAdmin = {
            ajaxUrl: "' . admin_url('admin-ajax.php') . '",
            nonce: "' . wp_create_nonce('dockspace_frontend_nonce') . '"
        };
    </script>';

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
    $accent = get_field('color_accent', 'option') ?: '#0073aa';

    // Button Settings
    $btn_radius = get_field('button_radius', 'option') ?: '6px';
    $btn_shadow_key = get_field('button_shadow', 'option') ?: 'small';
    $btn_style = get_field('button_style', 'option') ?: 'flat';
    
    // Shadow Map
    $shadows = [
        'none' => 'none',
        'small' => '0 1px 2px 0 rgb(0 0 0 / 0.05)',
        'medium' => '0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1)',
        'large' => '0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1)',
    ];
    $btn_shadow_val = $shadows[$btn_shadow_key] ?? $shadows['small'];

    // Layout
    $container_narrow = get_field('container_width_narrow', 'option') ?: 768;
    $container_wide = get_field('container_width_wide', 'option') ?: 1280;
    
    // Page Transitions
    $page_transitions = get_field('page_transitions', 'option');

    // Global Image Settings
    $img_rounded = get_field('image_rounded_corners', 'option');
    $img_radius = $img_rounded ? '8px' : '0';

    // Button Style Logic
    $btn_bg = 'var(--theme-color-primary)';
    $btn_text = '#ffffff';
    $btn_border = '1px solid transparent';
    $btn_hover_filter = 'brightness(110%)';

    if ($btn_style === 'outline') {
        $btn_bg = 'transparent';
        $btn_text = 'var(--theme-color-primary)';
        $btn_border = '2px solid var(--theme-color-primary)';
        $btn_hover_filter = 'opacity(0.8)'; // Different hover for outline
    } elseif ($btn_style === 'gradient') {
        $btn_bg = 'linear-gradient(135deg, var(--theme-color-primary) 0%, var(--theme-color-accent) 100%)';
    }

    // Typography Scale
    $font_base = get_field('font_size_base', 'option') ?: '16px';
    $line_height = get_field('line_height_scale', 'option') ?: '1.6';

    echo "<style>:root {
        --theme-color-primary: {$primary};
        --theme-color-secondary: {$secondary};
        --theme-color-accent: {$accent};
        --theme-font-sans: {$css_vars['body']};
        --theme-font-heading: {$css_vars['heading']};
        
        /* Typography Scale */
        --theme-font-base: {$font_base};
        --theme-line-height: {$line_height};

        /* Buttons */
        --theme-btn-radius: {$btn_radius};
        --theme-btn-shadow: {$btn_shadow_val};
        --theme-btn-bg: {$btn_bg};
        --theme-btn-text: {$btn_text};
        --theme-btn-hover-border: {$btn_border}; // Same as default, changes on hover if needed
        --theme-btn-hover-filter: {$btn_hover_filter};

        /* Images */
        --theme-img-radius: {$img_radius};
        
        /* Layout */
        --theme-container-narrow: {$container_narrow}px;
        --theme-container-wide: {$container_wide}px;
    }
    
    html { font-size: var(--theme-font-base); }
    body { line-height: var(--theme-line-height); }
    ";
    
    // Page Transition Styles
    if ($page_transitions) {
        echo "body { opacity: 0; transition: opacity 0.4s ease-in-out; } body.page-loaded { opacity: 1; }";
    }
    
    echo "</style>";

    // Page Transition Script
    if ($page_transitions) {
        echo "<script>window.addEventListener('DOMContentLoaded', function() { document.body.classList.add('page-loaded'); });</script>";
    }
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

/**
 * Register Form Entry CPT
 */
add_action('init', function() {
    register_post_type('form_entry', [
        'labels' => [
            'name' => __('Form Entries', 'dockspace'),
            'singular_name' => __('Form Entry', 'dockspace'),
            'menu_name' => __('Form Entries', 'dockspace'),
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_menu' => true,
        'capability_type' => 'post',
        'map_meta_cap' => true,
        'hierarchical' => false,
        'supports' => ['title', 'editor', 'custom-fields'],
        'menu_icon' => 'dashicons-email',
        'menu_position' => 25,
        'rewrite' => false,
    ]);
});

/**
 * Handle Custom Contact Form Submission
 */
/**
 * Handle Custom Contact Form Submission
 */
$handle_contact_form = function() {
    // Check nonce
    if (!isset($_POST['nonce']) || !wp_verify_nonce($_POST['nonce'], 'dockspace_frontend_nonce')) {
        wp_send_json_error(['message' => 'Invalid security token. Please refresh the page.']);
    }
    
    // Verify required fields (or at least that we have data)
    if (empty($_POST['data'])) {
        wp_send_json_error(['message' => 'No data received.']);
    }

    // Basic sanitization of the data array
    $raw_data = $_POST['data'];
    $sanitized_data = [];
    
    // Check if data is array
    if (is_array($raw_data)) {
        foreach ($raw_data as $key => $value) {
            $key = sanitize_text_field($key);
            if (is_array($value)) {
                $value = implode(', ', array_map('sanitize_text_field', $value));
            } else {
                $value = sanitize_textarea_field($value);
            }
            $sanitized_data[$key] = $value;
        }
    }

    // Validate Required Fields
    if (!empty($_POST['_required_fields'])) {
        $required_fields = explode(',', sanitize_text_field($_POST['_required_fields']));
        foreach ($required_fields as $req_field) {
            $val = $sanitized_data[$req_field] ?? null;
            // Check if uploaded file exists for this field (since file inputs might not be in $_POST['data'] if strict)
            // Actually, for file inputs, we need to check if we processed them or if they are in $_FILES
            // But simplified check: string value empty?
            if (empty($val) && empty($_FILES['data']['name'][$req_field])) {
                 wp_send_json_error(['message' => sprintf('Field "%s" is required.', $req_field)]);
            }
        }
    }

    // Handle File Uploads
    $attachments = [];
    $uploaded_files_info = [];

    if (!empty($_FILES['data'])) {
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        
        $files = $_FILES['data'];
        foreach ($files['name'] as $key => $value) {
            if ($files['name'][$key]) {
                $file = [
                    'name'     => $files['name'][$key],
                    'type'     => $files['type'][$key],
                    'tmp_name' => $files['tmp_name'][$key],
                    'error'    => $files['error'][$key],
                    'size'     => $files['size'][$key]
                ];

                // Security: Generate a random filename
                $original_name = $files['name'][$key];
                $file_ext = pathinfo($original_name, PATHINFO_EXTENSION);
                $random_name = md5(uniqid() . microtime()) . '.' . $file_ext;
                $file['name'] = $random_name; // Rename the file in the array

                $upload_overrides = [
                    'test_form' => false,
                    // 'mimes' => ... // Use WP defaults (allows common types, blocks .php/.exe)
                ];

                $movefile = wp_handle_upload($file, $upload_overrides);

                if ($movefile && !isset($movefile['error'])) {
                    $attachments[] = $movefile['file']; // Path for wp_mail
                    $uploaded_files_info[$key] = $movefile['url']; // URL for message/DB
                    $sanitized_data[$key] = $original_name . "\n" . $movefile['url']; // Add to data for saving
                } else {
                    // Capture error for the email/admin to begin debugging
                    $error_msg = isset($movefile['error']) ? $movefile['error'] : 'Unknown upload error';
                    $sanitized_data[$key] = 'Upload Failed: ' . $error_msg;
                }
            }
        }
    }

    // Email Config
    $to = !empty($_POST['target_email']) ? sanitize_email($_POST['target_email']) : '';
    if (!is_email($to)) {
        $to = get_option('admin_email');
    }

    $subject = !empty($_POST['form_subject']) ? sanitize_text_field($_POST['form_subject']) : 'New Form Submission';
    
    // Build Message
    $message = "New submission from your website:\n\n";
    foreach ($sanitized_data as $label => $val) {
        $message .= $label . ":\n" . $val . "\n\n";
    }
    
    // Headers
    $headers = ['Content-Type: text/plain; charset=UTF-8'];
    
    // Try to find a reply-to (and a name for the title)
    $replyTo = '';
    $submitterName = 'Guest';
    
    foreach ($sanitized_data as $k => $v) {
        if (empty($replyTo) && stripos($k, 'email') !== false && is_email($v)) {
            $replyTo = $v;
        }
        if ($submitterName === 'Guest' && (stripos($k, 'name') !== false || stripos($k, 'vorname') !== false)) {
            $submitterName = $v;
        }
    }
    
    if ($replyTo) {
        $headers[] = 'Reply-To: ' . $replyTo;
    }

    // Save to Database (CPT)
    $post_title = sprintf('Submission from %s - %s', $submitterName, date('Y-m-d H:i'));
    
    $post_id = wp_insert_post([
        'post_type' => 'form_entry',
        'post_title' => $post_title,
        'post_content' => $message, // Save full message in content
        'post_status' => 'publish', // Or 'private'
    ]);
    
    if ($post_id) {
        // Save fields as meta
        foreach ($sanitized_data as $key => $value) {
            update_post_meta($post_id, $key, $value);
        }
        update_post_meta($post_id, '_target_email', $to);
        
        // Save attachment paths specifically if needed
        if(!empty($uploaded_files_info)) {
             update_post_meta($post_id, '_attachments', $uploaded_files_info);
        }
    }

    // Send Email
    $sent = wp_mail($to, $subject, $message, $headers, $attachments);

    if ($sent) {
        $success_msg = !empty($_POST['custom_success_message']) ? sanitize_text_field($_POST['custom_success_message']) : 'Message sent successfully!';
        wp_send_json_success(['message' => $success_msg]);
    } else {
        // Log error if needed: error_log('WP Mail failed: ' . print_r($sanitized_data, true));
        wp_send_json_error(['message' => 'Failed to send email. Please try again later.']);
    }
};

add_action('wp_ajax_submit_custom_contact_form', $handle_contact_form);
add_action('wp_ajax_nopriv_submit_custom_contact_form', $handle_contact_form);

/**
 * Handle Live Search AJAX
 */
$handle_live_search = function() {
    $term = sanitize_text_field($_GET['s'] ?? '');
    
    if (empty($term)) {
        wp_send_json_success([]);
    }

    $query = new \WP_Query([
        's' => $term,
        'post_type' => ['post', 'page'], // Extend if needed products, etc.
        'post_status' => 'publish',
        'posts_per_page' => 6,
    ]);

    $results = [];

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            $results[] = [
                'title' => get_the_title(),
                'url' => get_permalink(),
                'excerpt' => wp_trim_words(get_the_excerpt(), 15),
                'date' => get_the_date('M d, Y'),
            ];
        }
        wp_reset_postdata();
    }

    wp_send_json_success($results);
};

add_action('wp_ajax_dockspace_live_search', $handle_live_search);
add_action('wp_ajax_nopriv_dockspace_live_search', $handle_live_search);