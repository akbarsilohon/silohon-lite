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


// Generate Post Thumbnail -------------------
function slt_generate_thumbnail( $id, $size, $class, $loading ){
    $thumbnail = '';
    if( has_post_thumbnail( $id )){
        $thumbnail .= get_the_post_thumbnail( 
            $id,
            $size,
            array(
                'class'         =>  $class,
                'loading'       =>  $loading
            )
        );
    } else {
        $getContent = get_the_content( null, false, $id );
        $cover = '';

        preg_match('/<img.+src=[\'"]([^\'"]+)[\'"].*>/i', $getContent, $cover);

        if(!empty($cover[1])){
            $thumbnail .= '<img width="350" height="300" src="'. esc_url(SLT_LOAD) .'" data-src="'. $cover[1] .'" class="'. $class .'" alt="'.get_the_title($id).'" loading="'.$loading.'"/>';
        } else {
            $thumbnail .= '<img src="'. esc_url(SLT_LOAD) .'" alt="'. get_the_title($id) .'" class="'. $class .'" width="480" height="270" />';
        }
    }

    return $thumbnail;
}

// Kategori dengan link
function slt_cat_link( $class ){
    $categories = get_the_category();
    $sparator = ', ';
    $output = '';
    $i = 1;

    if(!empty($categories)){
        foreach( $categories as $category ){
            if( $i > 1 ){
                $output .= $sparator;
            }

            $output = '<a class="'. $class .'" href="' . esc_url( get_category_link( $category->term_id ) ) . '" title="'. esc_html( $category->name ) .'">' . esc_html( $category->name ) . '</a>';
        }
    }

    echo $output;
}

// Kategori tanpa link
function slt_cat_no_link(){
    $categories = get_the_category();
    $sparator = ', ';
    $output = '';
    $i = 1;

    if(!empty($categories)){
        foreach( $categories as $category ){
            if( $i > 1 ){
                $output .= $sparator;
            }

            $output = esc_html( $category->name );
        }
    }

    echo $output;
}

// Excerpt more 
add_filter('excerpt_more', function(){
    return '...';
});

add_filter('excerpt_length', function(){
    return 20;
});

// Replace image for lazyload ============
if(!is_admin()){
    add_filter( 'the_content', 'lazy_load_conten_img' );
    add_filter( 'widget_text', 'lazy_load_conten_img' );
    
    add_filter( 'wp_get_attachment_image_attributes', 'slt_img_attchment_attributes', 10, 2 );
    
    function lazy_load_conten_img( $content ){
        $content = preg_replace( '/(<img.+?)(src)(\s*=\s*["\']([^"\']*)["\'])/i', '$1data-$2$3', $content );
        return $content;
    }
    
    function slt_img_attchment_attributes( $atts, $attachment ){
        $atts[ 'data-src' ] = $atts[ 'src' ];
        $atts[ 'src' ] = SLT_LOAD;
    
        if( isset( $atts[ 'srcset' ])){
            unset( $atts[ 'srcset' ] );
        }
    
        return $atts;
    }
}