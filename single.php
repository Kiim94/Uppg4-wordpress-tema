<?php get_header();

?>

<main id="single-news">
    <?php 
    //kontroll: finns inlägg?
    if (have_posts()): ?>
        <?php 
        //så länge det finns inlägg, skriv ut dem
        while (have_posts()):
            the_post(); ?>
            <article>
                <h1><?php 
                //skriv ut rubrik/titel på posten
                the_title(); ?></h1>
                <p class="news-date"><?php 
                //skriv ut datumet
                echo get_the_date(); ?></p>
                <?php 
                //om posten har en bild/thumbnail, skriv ut den som stor
                if (has_post_thumbnail()): ?>
                    <?php the_post_thumbnail("large"); ?>
                <?php endif; ?>

                <div class="news-content"><?php the_content(); ?></div>
            </article>
        <?php endwhile; ?>
    <?php endif; ?>
</main>
<?php get_footer(); ?>