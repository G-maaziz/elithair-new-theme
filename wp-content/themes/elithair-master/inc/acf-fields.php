<?php 
    function load_block_fields() {
        foreach (glob(get_template_directory() . '/blocks/*/fields.php') as $file) {
            include_once $file;
        }
    }
    add_action('acf/init', 'load_block_fields');