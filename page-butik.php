<?php
/*
Template Name: Butik
*/
get_header();
?>

<main>
    <section id="store-section">
        <div class="store-heading">
            <p class="greeting">VÅRT UTBUD</p>
            <h1>Butik</h1>
            <p>Utrustning och tillbehör för din nästa spelkväll!</p>
            <p>I butiken erbjuder vi rollspelsböcker, tärningar, figurer och mycket annat som förgyllar ditt och din
                grupps nästa äventyr.</p>
        </div>

        <div class="store-grid">
            <?php
            $product_query = new WP_Query(array(
                "post_type" => "product",
                "posts_per_page" => "-1",
                "post_status" => "publish"
            ));

            if ($product_query->have_posts()):
                while ($product_query->have_posts()):
                    $product_query->the_post();
                    ?>
                    <article class="store-card">
                        <h2><?php the_title(); ?></h2>
                        <?php if (has_post_thumbnail()): ?>
                            <?php the_post_thumbnail(); ?>
                        <?php endif; ?>

                        <?php the_excerpt(); ?>
                        <strong><?php echo esc_html(get_field("product_price")); ?> kr</strong>
                        <button type="button">Lägg i varukorgen</button>
                    </article>
                <?php endwhile;
            else: ?>
                <p>Just nu finns inga produkter i butiken</p>
            <?php endif;

            wp_reset_postdata(); ?>

        </div>
    </section>
</main>

<?php get_footer(); ?>