<?php
/**
 * 404 Template Silohon Lite
 * 
 * @package silohon-lite
 * 
 * @link https://github.com/akbarsilohon/silohon-lite
 */
get_header(); ?>

<main id="main" class="fastPosts">
    <div class="_404_box">
        <h1 class="_404_title">404</h1>
        <h2 class="_404_second_title">Page Not Found!</h2>
        <p class="_404_text">Sorry, the page you're looking for couldn't be found. It may have been moved or the URL you entered may be incorrect.</p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="_404_button">Home</a>
    </div>
</main>

<?php get_footer();