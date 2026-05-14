<?php
// ==========================================================================
// FRONTEND ASSETS (Users Site)
// ==========================================================================
function hello_elementor_child_frontend_assets()
{
    // Parent theme style
    wp_enqueue_style(
        'parent-style',
        get_template_directory_uri() . '/style.css'
    );

    // Child theme main style
    wp_enqueue_style(
        'child-style',
        get_stylesheet_uri(),
        array('parent-style')
    );

    // Custom frontend CSS
    wp_enqueue_style(
        'codex-user-style',
        get_stylesheet_directory_uri() . '/assets/css/style.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/style.css')
    );

    // Frontend JS
    wp_enqueue_script(
        'codex-user-js',
        get_stylesheet_directory_uri() . '/assets/js/script.js',
        array('jquery'),
        filemtime(get_stylesheet_directory() . '/assets/js/script.js'),
        true
    );
}
add_action('wp_enqueue_scripts', 'hello_elementor_child_frontend_assets');



// ==========================================================================
// FRONTEND ASSETS (Admin Site)
// ==========================================================================
function hello_elementor_child_admin_assets($hook)
{
    // Admin CSS
    wp_enqueue_style(
        'codex-admin-style',
        get_stylesheet_directory_uri() . '/assets/css/admin.css',
        array(),
        filemtime(get_stylesheet_directory() . '/assets/css/admin.css')
    );

    // Admin JS
    wp_enqueue_script(
        'codex-admin-js',
        get_stylesheet_directory_uri() . '/assets/js/admin.js',
        array('jquery'),
        filemtime(get_stylesheet_directory() . '/assets/js/admin.js'),
        true
    );

    // admin ajax url
    wp_localize_script(
        'codex-admin-js',
        'villa_admin_obj',
        array(
            'ajax_url' => admin_url('admin-ajax.php'),
        )
    );
}
add_action('admin_enqueue_scripts', 'hello_elementor_child_admin_assets');



// =========================================================
// helper file require
// =========================================================
require_once get_stylesheet_directory() . '/helper/status-color-config.php';
require_once get_stylesheet_directory() . '/helper/meta-config.php';


// ==============================
// Include All File
// ==============================
require_once get_stylesheet_directory() . '/init/hook.php';
require_once get_stylesheet_directory() . '/init/actions.php';
require_once get_stylesheet_directory() . '/includes/custom-columns.php';
require_once get_stylesheet_directory() . '/includes/custom-meta-box.php';
