<?php
    function register_custom_blocks() {
        foreach (glob(get_template_directory() . '/blocks/*/block.json') as $block) {
            register_block_type($block);
        }
    }
    add_action('init', 'register_custom_blocks');