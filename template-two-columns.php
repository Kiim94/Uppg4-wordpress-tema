<?php
/*
Template Name: Två Spalter
 */
get_header();
?>

<main class="two-column-layout">
    <section class="main-content">
        <?php
        while (have_posts()):
            the_post();
            the_content();
        endwhile;
        ?>
    </section>
    <aside class="sidebar">
        <h2>Senaste nytt</h2>
        <?php
        $news_query = new WP_Query(array(
            "post_type" => "post",
            "posts_per_page" => 3,
            "post_status" => "publish"
        ));

        if ($news_query->have_posts()):
            while ($news_query->have_posts()):
                $news_query->the_post();
                ?>
                <article>
                    <h3><?php the_title(); ?></h3>
                    <a href="<?php the_permalink(); ?>">Läs mer</a>
                </article>
                <?php
            endwhile;
        endif;
        wp_reset_postdata();
        ?>
    </aside>
</main>

<?php get_footer();?>