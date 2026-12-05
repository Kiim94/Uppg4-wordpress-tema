<footer id="footer">
    <?php 
    //widget område. säger att om sidebar är aktiv med footer widget, visa en div med klassen footer-widgets.
    if (is_active_sidebar("footer-widget")) : ?>
        <div class="footer-widgets">
            <?php dynamic_sidebar("footer-widget"); ?>
    </div>
    <?php endif;?>
    <p>&copy; Nat20</p>
</footer>
<?php 
//wordpress hook. Wordpress + plugin får möjlighet att lägga till kod innan body stängs
wp_footer(); ?>
</body>
</html>