<?php
/*
Template Name: Nyheter
*/
get_header();
?>

<main>

    <section id="news-section">
        <h1>SENASTE NYTT</h1>
        <p>Håll dig uppdaterad med de senaste nyheterna!</p>
    </section>

    <section id="news-grid-container">
        <div id="news-grid">
            <?php

            //skapa en variabel/objekt av klassen WP_Query
            $news_query = new WP_Query(array(
                "post_type" => "post", //typen av post
                "posts_per_page" => 3, //visa 3 poster på sidan
                "post_status" => "publish" //status på den
            ));
            //om det finns poster, och medan det finns poster, visa dem
            if ($news_query->have_posts()):
                while ($news_query->have_posts()):
                    $news_query->the_post();
                    ?>
                    <article class="news-card">

                        <?php
                        //om det finns en thumbnail, visa den
                        if (has_post_thumbnail()) {
                            the_post_thumbnail();
                        }
                        ?>

                        <div class="news-info">
                            <span class="news-date"><?php echo get_the_date(); ?></span>
                            <h2><?php the_title(); ?></h2>
                            <?php the_excerpt(); ?>
                            <a href="<?php the_permalink(); ?>">Läs mer</a>
                        </div>
                    </article>
                <?php endwhile;
            endif;
            //reset: återställer global postdata så att WP-funktioner efteråt inte råkar använda fel inlägg. "Stäng in dem"
            wp_reset_postdata();
            ?>
        </div>
    </section>
</main>

<?php
get_footer();
?>