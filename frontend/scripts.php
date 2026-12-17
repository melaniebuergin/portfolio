
<?php

function portfolio_load_graphicproject_scripts() {

    // Graphicproject
    $script_path = get_theme_file_path('/frontend/scripts/graphicproject.js');

    if (file_exists($script_path)) {

        wp_enqueue_script(
            'graphicproject-gallery',
            get_theme_file_uri('/frontend/scripts/graphicproject.js'),
            array(),
            filemtime($script_path),
            true
        );

    }

    // Photographicproject
    $photo_path = get_theme_file_path('/frontend/scripts/photographicproject.js');

    if (file_exists($photo_path)) {
        wp_enqueue_script(
            'photographicproject-gallery',
            get_theme_file_uri('/frontend/scripts/photographicproject.js'),
            array(),
            filemtime($photo_path),
            true
        );
    }


}

add_action('wp_enqueue_scripts', 'portfolio_load_graphicproject_scripts','portfolio_load_photographicproject_scripts');
