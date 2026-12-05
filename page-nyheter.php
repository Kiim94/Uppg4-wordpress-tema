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
            //hämta senaste nyher och visa dem
            $news_query = new WP_Query(array('post_type' => 'post', 'posts_per_page' => 3, 'post_status' => 'publish'));

            if ($news_query->have_posts()):

                //looptiloop
                while ($news_query->have_posts()):
                    $news_query->the_post(); ?>
                    <article class="news-card">

                        <?php
                        //visa utvald bild om det finns en
                        if (has_post_thumbnail()):
                            the_post_thumbnail('medium');
                        endif; ?>
                        <div class="news-info">
                            <span class="news-date"><?php echo esc_html(get_the_date()); ?></span>
                            <h2><?php the_title(); ?></h2>

                            <?php the_excerpt(); ?>
                            <a href="<?php echo esc_url(get_permalink()); ?>">Läs mer</a>
                        </div>
                    </article>
                <?php endwhile; else: ?>
                <p>Det finns inga nyheter just nu.</p>
            <?php endif;

            wp_reset_postdata(); ?>
        </div>
        </div>
    </section>
</main>

<?php
get_footer();
    ?>