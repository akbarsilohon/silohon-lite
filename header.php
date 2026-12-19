<?php
/**
 * Header tema Silohon Lite
 * 
 * @package silohon-lite
 * 
 * @link https://github.com/akbarsilohon/silohon-lite
 */
$option = get_option('slt', []);
$logo = isset($option['logo']) && !empty($option['logo']) ? esc_url($option['logo']) : SLT_URL . '/assets/image/logo.webp';
?>

<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
    <header class="fast_header">
        <div class="slt_inner">
            <a href="<?php echo home_url('/'); ?>" class="slt_home">
                <img src="<?php echo $logo; ?>" alt="<?php bloginfo( 'name' ); ?>" class="slt_logo" width="280" height="80" loading="eager">
            </a>

            <button type="button" class="menu_open" id="menuOpen" aria-label="Buka menu" aria-controls="flexbox" aria-expanded="false">
                <svg xmlns="http://www.w3.org/2000/svg" height="20" width="17.5" viewBox="0 0 448 512">
                    <path d="M0 96C0 78.3 14.3 64 32 64l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 128C14.3 128 0 113.7 0 96zM0 256c0-17.7 14.3-32 32-32l384 0c17.7 0 32 14.3 32 32s-14.3 32-32 32L32 288c-17.7 0-32-14.3-32-32zM448 416c0 17.7-14.3 32-32 32L32 448c-17.7 0-32-14.3-32-32s14.3-32 32-32l384 0c17.7 0 32 14.3 32 32z"/>
                </svg>
            </button>
        </div>
    </header>

    <div id="flexbox" class="slt_flexbox">
        <div class="slt_flexheader">
            <a href="<?php echo home_url(); ?>" class="slt_flx_hm">
                <?php bloginfo( 'name' ); ?>
            </a>
            <button type="button" class="menu_close" id="menuClose" aria-label="Tutup menu">
                <svg xmlns="http://www.w3.org/2000/svg" height="20" width="15" viewBox="0 0 384 512">
                    <path d="M55.1 73.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L147.2 256 9.9 393.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L192.5 301.3 329.9 438.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L237.8 256 375.1 118.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L192.5 210.7 55.1 73.4z"/>
                </svg>
            </button>
        </div>
        <div class="slt_flxbody">
            <div class="slt_global_search">
                <form action="<?php echo home_url('/'); ?>" method="get" class="slt_search">
                    <input type="search" name="s" id="blog_search" class="slt_search_input" placeholder="Search here..." required autocomplete="off">
                    <button type="submit" class="slt_search_submit">
                        <svg xmlns="http://www.w3.org/2000/svg" height="20" width="17.5" viewBox="0 0 448 512">
                            <path d="M448 449L301.2 300.2c20-27.9 31.9-62.2 31.9-99.2 0-93.1-74.7-168.9-166.5-168.9-91.9-.1-166.6 75.7-166.6 168.8S74.7 369.8 166.5 369.8c39.8 0 76.3-14.2 105-37.9L417.5 480 448 449zM166.5 330.8c-70.6 0-128.1-58.3-128.1-129.9S95.9 71 166.5 71 294.6 129.3 294.6 200.9 237.2 330.8 166.5 330.8z"/>
                        </svg>
                    </button>
                </form>
            </div>

            <?php 
                wp_nav_menu(
                    array(
                        'theme_location'        =>  'header',
                        'container'             =>  'ul',
                        'menu_class'            =>  'flexMenu',
                        'menu_id'               =>  'flexMenu',
                        'fallback_cb'           =>  false,
                        'link_before'           =>  '<span class="menu-link">',
                        'link_after'            => '</span>'
                    )
                );
            ?>
        </div>
    </div>
    <div class="slt_overlay" id="sltOverlay"></div>