<?php 
    require_once get_template_directory() . '/elithair-master/inc/register-blocks.php';

    add_filter('acf/settings/save_json', function () {
    return get_template_directory() . '/acf-json';
    });

    add_filter('acf/settings/load_json', function ($paths) {
    $paths[] = get_template_directory() . '/acf-json';
    return $paths;
    });