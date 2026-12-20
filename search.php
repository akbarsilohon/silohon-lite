<?php
/**
 * Paga result search Silohon Lite Tempalate
 * 
 * @package silohon-lite
 * 
 * @link https://github.com/akbarsilohon/silohon-lite
 */
get_header(); ?>

<main id="main" class="fastPosts">
    <?php if(have_posts()){ ?>
        <div class="slt_blog_child">
            <div class="slt_search_box">
                <form method="get" action="<?php echo esc_url(home_url('/')); ?>" class="slt_search_form">
                    <input type="search" name="s" value="<?php echo esc_attr(get_search_query()); ?>" placeholder="Search..." class="slt_search_input">
                    <button type="submit" class="slt_search_button">Search</button>
                </form>
            </div>

            <?php while(have_posts()){
                the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" class="slt_child_post">
                        <a href="<?php the_permalink(); ?>" class="slt_child_cover">
                            <?php echo slt_generate_thumbnail( get_the_ID(), 'full', 'slt_child_cover_img', 'lazy'); ?>
                        </a>
                        <div class="slt_child_body">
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
                            <a href="<?php the_permalink(); ?>" class="slt_child_title_link">
                                <?php the_title('<h2 class="slt_child_title">', '</h2>'); ?>
                            </a>
                            <?php the_excerpt(); ?>
                        </div>
                    </article>
                <?php
            } ?>
        </div>

        <div class="slt_pagination">
            <?php 
                echo paginate_links(
                    array(
                        'mid_size'      =>  2,
                        'show_all'      =>  false,
                        'prev_next'     =>  true
                    )
                );
            ?>
        </div>
        <?php
    } else { ?>
        <div class="box_tanpa_posts">
            <span class="slt_box_icon">
                <svg xmlns="http://www.w3.org/2000/svg" height="20" width="20" viewBox="0 0 512 512">
                    <path d="M224 24c0-13.3 10.7-24 24-24 145.8 0 264 118.2 264 264 0 13.3-10.7 24-24 24s-24-10.7-24-24c0-119.3-96.7-216-216-216-13.3 0-24-10.7-24-24zM80 96c26.5 0 48 21.5 48 48l0 224c0 26.5 21.5 48 48 48s48-21.5 48-48-21.5-48-48-48c-8.8 0-16-7.2-16-16l0-64c0-8.8 7.2-16 16-16 79.5 0 144 64.5 144 144S255.5 512 176 512 32 447.5 32 368l0-224c0-26.5 21.5-48 48-48zm168 0c92.8 0 168 75.2 168 168 0 13.3-10.7 24-24 24s-24-10.7-24-24c0-66.3-53.7-120-120-120-13.3 0-24-10.7-24-24s10.7-24 24-24z"/>
                </svg>
            </span>
            <h1 class="slt_notingpost_title">Nothing Posts</h1>
            <p class="slt_nothing_p">Your search for "<?php echo $s; ?>" not found!</p>
        </div>
        <?php
    } ?>
</main>

<?php get_footer();