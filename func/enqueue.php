<?php
/**
 * Handler script dan css
 * 
 * @package silohon-lite
 * 
 * @link https://github.com/akbarsilohon/silohon-lite
 * 
 * @author Akbar Silohon
 */

add_action('admin_enqueue_scripts', function(){
    $allow = [
        'slt'
    ];

    $page = isset($_GET['page']) ? sanitize_text_field(wp_unslash($_GET['page'])) : '';
    if(in_array($page, $allow, true)){
        wp_enqueue_media();
        wp_enqueue_style(
            'slt-font-awesome',
            'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css',
            [],
            null,
            'all'
        );

        wp_enqueue_style( 
            'slt-admin-css', 
            SLT_URL . '/assets/css/admin.css',
            array(),
            fileatime(SLT_DIR . '/assets/css/admin.css'),
            'all'
        );

        wp_enqueue_script( 
            'slt-admin-js', 
            SLT_URL . '/assets/js/admin.js', 
            array(), 
            fileatime( SLT_DIR . '/assets/js/admin.js'), 
            true
        );
    }
});

add_action('wp_enqueue_scripts', function(){
    wp_enqueue_style( 
        'slt-main-css', 
        SLT_URL . '/assets/css/main.css', 
        array(), 
        fileatime(SLT_DIR . '/assets/css/main.css'), 
        'all' 
    );

    wp_enqueue_script( 
        'slt-main-js', 
        SLT_URL . '/assets/js/main.js', 
        array(), 
        fileatime( SLT_DIR . '/assets/js/main.js'), 
        true
    );
});


add_action('wp_head', function(){
    $option = get_option('slt', []);
    $main_color = !empty($option['main_color']) ? $option['main_color'] : '#7028E8';
    ?>
    <style>
        :root{
            --slt-main-color: <?php echo esc_attr($main_color); ?>;
        }
    </style>
    <?php
}, 1);