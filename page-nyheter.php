<?php
get_header();
?>

<main>

    <section id="news-section">
        <h1>SENASTE NYTT</h1>
        <p>Håll dig uppdaterad med de senaste nyheterna från vår butik!</p>
    </section>

    <section id="news-grid-container">
        <div id="news-grid">
            <?php 
            //valde att ha posts_per_page enbart: wordpress ville inte skapa fler kategorier åt mig?
            query_posts("posts_per_page=3");

            if (have_posts()) {
                while (have_posts()) {
                    the_post();
                    ?>
                    <article class="news-card">

                        <?php
                        if (has_post_thumbnail()) {
                            the_post_thumbnail();
                        }
                        ?>

                        <div class="news-info">
                            <span class="news-date"><?php echo get_the_date(); ?></span>
                            <h2><?php the_title(); ?></h2>
                            <p><?php the_excerpt(); ?></p>
                            <a href="<?php the_permalink(); ?>">Läs mer</a>
                        </div>
                    </article>

                <?php }
            }
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
?>