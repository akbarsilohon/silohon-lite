<?php
/**
 * Halaman single page Silohon Lite
 * 
 * @package silohon-lite
 * 
 * @link https://github.com/akbarsilohon/silohon-lite
 */
get_header(); ?>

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
                <span class="slt_brealink"><?php the_title(); ?></span>
            </div>

            <?php the_title('<h1 class="slt_singulartitle">', '</h1>'); ?>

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

        <div class="slt_singular_content">
            <?php the_content(); ?>
        </div>
    </article>
</main>

<?php
get_footer();