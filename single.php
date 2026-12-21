<?php
/**
 * Single Post Silohon Lite
 * 
 * @package silohon-lite
 * 
 * @link https://github.com/akbarsilohon/silohon-lite
 */
get_header();

$rka = get_option('rka', []);
$showNormalAD = isset($rka['ad_normal_page']) ? (bool) $rka['ad_normal_page'] : false;
$rkaAds = isset($rka['ad_code']) && !empty($rka['ad_code']) ? $rka['ad_code'] : [];
$iklan1 = isset($rkaAds[1]) && !empty($rkaAds[1]) ? $rkaAds[1] : '';
$iklan2 = isset($rkaAds[2]) && !empty($rkaAds[2]) ? $rkaAds[2] : '';
$iklan3 = isset($rkaAds[3]) && !empty($rkaAds[3]) ? $rkaAds[3] : '';

if(function_exists('rka_iklan_normal_page')){
    if(rka_iklan_normal_page() && $showNormalAD && !empty($iklan1)){ ?>
        <div class="roket_normal_ad">
            <?php echo $iklan1; ?>
        </div>
        <?php
    }
}
?>

<main id="main" class="fastPosts">
    <article id="post-<?php the_ID(); ?>" class="sltSingular">
        <div class="slt_singularheader">
            <div class="slt_breadch">
                <a href="<?php echo home_url('/'); ?>" class="slt_brealink">
                    <svg xmlns="http://www.w3.org/2000/svg" height="14" width="14" viewBox="0 0 512 512">
                        <path d="M240 6.1c9.1-8.2 22.9-8.2 32 0l232 208c9.9 8.8 10.7 24 1.8 33.9s-24 10.7-33.9 1.8l-8-7.2 0 205.3c0 35.3-28.7 64-64 64l-288 0c-35.3 0-64-28.7-64-64l0-205.3-8 7.2c-9.9 8.8-25 8-33.9-1.8s-8-25 1.8-33.9L240 6.1zm16 50.1L96 199.7 96 448c0 8.8 7.2 16 16 16l48 0 0-104c0-39.8 32.2-72 72-72l48 0c39.8 0 72 32.2 72 72l0 104 48 0c8.8 0 16-7.2 16-16l0-248.3-160-143.4zM208 464l96 0 0-104c0-13.3-10.7-24-24-24l-48 0c-13.3 0-24 10.7-24 24l0 104z"/>
                    </svg>
                    <span class="sltbretext">Home</span>
                </a>
                <span class="sltbrespar">
                    <svg xmlns="http://www.w3.org/2000/svg" height="12" width="6" viewBox="0 0 256 512">
                        <path d="M247.1 233.4c12.5 12.5 12.5 32.8 0 45.3l-160 160c-12.5 12.5-32.8 12.5-45.3 0s-12.5-32.8 0-45.3L179.2 256 41.9 118.6c-12.5-12.5-12.5-32.8 0-45.3s32.8-12.5 45.3 0l160 160z"/>
                    </svg>
                </span>
                <?php slt_cat_link('slt_brealink'); ?>
            </div>
            <?php the_title('<h1 class="slt_singulartitle">', '</h1>'); ?>
            <div class="slt_singularmeta">
                <?php
                    $ids = get_post_field( 'post_author', get_the_ID());
                    $names = get_the_author_meta( 'display_name', $ids );
                    $web = get_author_posts_url( $ids );
                    $avatar = get_avatar_url( $ids, array('size' => 150));

                    echo '<img width="150" height="150" alt="'.$names.'" class="slsAuth_img" src="'. $avatar .'">';
                ?>
                <div class="slt_singularmeta_body">
                    <a href="<?php echo home_url('/author/') . get_the_author_meta( 'user_nicename', $ids ); ?>" class="slsUthUri">
                        <svg xmlns="http://www.w3.org/2000/svg" height="12" width="10.5" viewBox="0 0 448 512">
                            <path d="M144 128a80 80 0 1 1 160 0 80 80 0 1 1 -160 0zm208 0a128 128 0 1 0 -256 0 128 128 0 1 0 256 0zM48 480c0-70.7 57.3-128 128-128l96 0c70.7 0 128 57.3 128 128l0 8c0 13.3 10.7 24 24 24s24-10.7 24-24l0-8c0-97.2-78.8-176-176-176l-96 0C78.8 304 0 382.8 0 480l0 8c0 13.3 10.7 24 24 24s24-10.7 24-24l0-8z"/>
                        </svg>
                        <span class="slsAuthName"> <?php echo $names; ?></span>
                    </a>
                    <time class="slt_singulardate" datetime="<?php echo esc_attr(get_the_date('c')); ?>">
                        <svg xmlns="http://www.w3.org/2000/svg" height="12" width="10.5" viewBox="0 0 448 512">
                            <path d="M120 0c13.3 0 24 10.7 24 24l0 40 160 0 0-40c0-13.3 10.7-24 24-24s24 10.7 24 24l0 40 32 0c35.3 0 64 28.7 64 64l0 288c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 128C0 92.7 28.7 64 64 64l32 0 0-40c0-13.3 10.7-24 24-24zM384 432c8.8 0 16-7.2 16-16l0-64-88 0 0 80 72 0zm16-128l0-80-88 0 0 80 88 0zm-136 0l0-80-80 0 0 80 80 0zm-128 0l0-80-88 0 0 80 88 0zM48 352l0 64c0 8.8 7.2 16 16 16l72 0 0-80-88 0zm136 0l0 80 80 0 0-80-80 0zM120 112l-56 0c-8.8 0-16 7.2-16 16l0 48 352 0 0-48c0-8.8-7.2-16-16-16l-264 0z"/>
                        </svg>
                        <?php echo get_the_time('F D Y'); ?>
                    </time>
                </div>
            </div>
            <?php if(has_post_thumbnail()){ ?>
                <div class="slt_singularcover">
                    <?php the_post_thumbnail( 'full', array(
                        'class'     =>  'slt_singularthumb',
                        'loading'   =>  'eager'
                    )); ?>
                </div>
                <?php
            } ?>
        </div>
        <?php
        if(function_exists('rka_iklan_normal_page')){
            if(rka_iklan_normal_page() && $showNormalAD && !empty($iklan2)){ ?>
                <div class="roket_normal_ad">
                    <?php echo $iklan2; ?>
                </div>
                <?php
            }
        }
        ?>

        <div class="slt_singular_content">
            <?php the_content(); ?>
        </div>
    </article>

    <?php
    if(function_exists('rka_iklan_normal_page')){
        if(rka_iklan_normal_page() && $showNormalAD && !empty($iklan3)){ ?>
            <div class="roket_normal_ad">
                <?php echo $iklan3; ?>
            </div>
            <?php
        }
    }
    ?>

    <?php 
    /**
     * Render tag single posts
     * 
     * @package silohon-lite
     * 
     * @link https://github.com/akbarsilohon/silohon-lite
     */
    $tags = get_the_tags();
    if($tags){ ?>
        <div class="slt_singulartags">
            <?php foreach( $tags as $tag ){ ?>
                <a href="<?php echo esc_url(get_tag_link($tag->term_id)); ?>" class="slt_singtag">
                    <svg xmlns="http://www.w3.org/2000/svg" height="14" width="14" viewBox="0 0 512 512">
                        <path d="M214.7 .7c17.3 3.7 28.3 20.7 24.6 38l-19.1 89.3 126.5 0 22-102.7C372.4 8 389.4-3 406.7 .7s28.3 20.7 24.6 38L412.2 128 480 128c17.7 0 32 14.3 32 32s-14.3 32-32 32l-81.6 0-27.4 128 67.8 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-81.6 0-22 102.7c-3.7 17.3-20.7 28.3-38 24.6s-28.3-20.7-24.6-38l19.1-89.3-126.5 0-22 102.7c-3.7 17.3-20.7 28.3-38 24.6s-28.3-20.7-24.6-38L99.8 384 32 384c-17.7 0-32-14.3-32-32s14.3-32 32-32l81.6 0 27.4-128-67.8 0c-17.7 0-32-14.3-32-32s14.3-32 32-32l81.6 0 22-102.7C180.4 8 197.4-3 214.7 .7zM206.4 192l-27.4 128 126.5 0 27.4-128-126.5 0z"/>
                    </svg>
                    <span class="slt_singtag_text">
                        <?php echo esc_html($tag->name); ?>
                    </span>
                </a>
                <?php
            } ?>
        </div>
        <?php
    }


    /**
     * Related posts Silohon Lite
     * 
     * @package silohon-lite
     * 
     * @link https://github.com/akbarsilohon/silohon-lite
     */
    $relateds = new WP_Query(array(
        'post_type' => 'post',
        'posts_per_page' => 6,
        'post__not_in' => array(get_the_ID()),
        'category__in' => wp_get_post_categories(get_the_ID()),
        'orderby' => 'rand',
        'ignore_sticky_posts' => true
    ));

    if( $relateds->have_posts()){ ?>
        <section class="sltmau">
            <h3 class="slt_rofidanwage">Related Posts</h3>
            <div class="slt_rofisugeh">
                <?php while( $relateds->have_posts()){
                    $relateds->the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" class="slt_rofi_keluarnegeri">
                        <a href="<?php the_permalink(); ?>" class="slt_rofingocok">
                            <?php echo slt_generate_thumbnail( get_the_ID(), 'large', 'slt_rofiin', 'lazy'); ?>
                        </a>
                        <div class="slt_sreee">
                            <div class="slt_child_metas">
                                <span class="slt_wgts">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="12" width="10.5" viewBox="0 0 448 512">
                                        <path d="M144 128a80 80 0 1 1 160 0 80 80 0 1 1 -160 0zm208 0a128 128 0 1 0 -256 0 128 128 0 1 0 256 0zM48 480c0-70.7 57.3-128 128-128l96 0c70.7 0 128 57.3 128 128l0 8c0 13.3 10.7 24 24 24s24-10.7 24-24l0-8c0-97.2-78.8-176-176-176l-96 0C78.8 304 0 382.8 0 480l0 8c0 13.3 10.7 24 24 24s24-10.7 24-24l0-8z"/>
                                    </svg>
                                    <span class="slt_wgts_text"><?php the_author(); ?></span>
                                </span>
                                <span class="slt_ssparat"></span>
                                <span class="slt_wgts">
                                    <svg xmlns="http://www.w3.org/2000/svg" height="12" width="10.5" viewBox="0 0 448 512">
                                        <path d="M120 0c13.3 0 24 10.7 24 24l0 40 160 0 0-40c0-13.3 10.7-24 24-24s24 10.7 24 24l0 40 32 0c35.3 0 64 28.7 64 64l0 288c0 35.3-28.7 64-64 64L64 480c-35.3 0-64-28.7-64-64L0 128C0 92.7 28.7 64 64 64l32 0 0-40c0-13.3 10.7-24 24-24zM384 432c8.8 0 16-7.2 16-16l0-64-88 0 0 80 72 0zm16-128l0-80-88 0 0 80 88 0zm-136 0l0-80-80 0 0 80 80 0zm-128 0l0-80-88 0 0 80 88 0zM48 352l0 64c0 8.8 7.2 16 16 16l72 0 0-80-88 0zm136 0l0 80 80 0 0-80-80 0zM120 112l-56 0c-8.8 0-16 7.2-16 16l0 48 352 0 0-48c0-8.8-7.2-16-16-16l-264 0z"/>
                                    </svg>
                                    <span class="slt_wgts_text"><?php echo get_the_time('d-m-Y'); ?></span>
                                </span>
                            </div>
                            <a href="<?php the_permalink(); ?>" class="slt_jaloksugih">
                                <?php the_title('<h3 class="slt_wajib_zakat">', '</h3>'); ?>
                            </a>
                        </div>
                    </article>
                    <?php
                } ?>
            </div>
        </section>
        <?php
    }

    wp_reset_postdata();
    ?>
</main>

<?php get_footer();