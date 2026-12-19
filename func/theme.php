<?php
/**
 * Default function Silohon Lite
 * 
 * @package silohon-lite
 * 
 * @link https://github.com/akbarsilohon/silohon-lite
 */
add_action('after_setup_theme', function(){
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'title-tag' );
    add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
    ));

    add_theme_support( 'responsive-embeds' );
    register_nav_menus(
        array(
            'header'        =>  __('Menu Header Primary', 'silohon-lite'),
            'footer'        =>  __('Menu Footer', 'silohon-lite')
        )
    );
});