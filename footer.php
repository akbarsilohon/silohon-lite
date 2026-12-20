<footer class="fas_footer">
    <div class="slt_ftop">
        <div class="finner">
            <?php 
                wp_nav_menu(
                    array(
                        'theme_location'        =>  'footer',
                        'container'             =>  'ul',
                        'menu_class'            =>  'menuFooter',
                        'menu_id'               =>  'menuFooter',
                        'fallback_cb'           =>  false
                    )
                );
            ?>
        </div>
    </div>
    <div class="slt_fbottom">
        <p class="botText">&copy; Copyright <?php echo bloginfo( 'name' ); ?> <?php echo the_time('Y'); ?></p>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>