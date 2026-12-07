<?php 
//hämtar header och placerar den överst på sidan
get_header(); ?>
    <main>
        <section id="hero" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(
        '<?php echo esc_url(get_header_image()); ?>">
            <div class="hero-content">
                <p class="greeting">DITT ÖDE AVGÖRS MED ETT TÄRNINGSKAST</p>
                <h1><?php the_field("hero_title");?></h1>
                <p><?php the_field('hero_description'); ?></p>
                <a href="<?php echo esc_url(home_url("/butik/"));?>" class="btn-primary">
                <?php the_field('hero_button_text'); ?>
            </a>
            </div>
        </section>

        <section id="featured-goods">
            <div class="section-start">
                <p class="greeting">VERKTYG FÖR DITT NÄSTA ÄVENTYR</p>
                <h2>Upptäck dina favoriter</h2>
                <p>Allt du behöver för dig och ditt party</p>
            </div>
            <div class="product-grid">
                <article class="product-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . "/images/d20-unsplash.jpg"); ?>" alt="Turkos d20 tärning">
                    <div class="prod-info">
                        <h3>Magiska tärningar</h3>
                        <p>Gör varje tärningskast lite extra magiskt.</p>
                        <a href="store.html">Hitta produkten</a>
                    </div>
                </article>
                <article class="product-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . "/images/dzmitry-dudov-dragon-figure.jpg"); ?>" alt="Drakfigurin">
                    <div class="prod-info">
                        <h3>Din karaktär</h3>
                        <p>Låt din karaktär representeras rätt.</p>
                        <a href="store.html">Hitta produkten</a>
                    </div>
                </article>
                <article class="product-card">
                    <img src="<?php echo esc_url(get_template_directory_uri() . "/images/osmany-m-leyva-aldana-dice-tower.jpg"); ?>" alt="Turkos d20 tärning">
                    <div class="prod-info">
                        <h3>Låt tornet avgöra</h3>
                        <p>Överlåt tärningens - och ditt - öde till ett tärningstorn.</p>
                        <a href="<?php echo esc_url(home_url("/butik")); ?>">Hitta produkten</a>
                    </div>
                </article>
            </div>
        </section>
        <section id="find-us">
            <div>
                <h2>Hitta hit!</h2>
                <p>Välkommen till Nat20! Vi ser fram emot att träffa dig och prata spel!</p>
            </div>
            <div id="find-content">
                <div class="find-info">
                    <h3><?php the_field("address_title");?></h3>
                    <p><?php the_field("contact_address");?></p>
                </div>
                <div class="find-info">
                    <h3><?php the_field("opening_hours_title");?></h3>
                    <p><?php 
                    //flera fält: nl2br() gör att det blir radbrytningar
                    echo nl2br(esc_html(get_field("opening_hours")));?></p>
                </div>
                <div class="find-info">
                    <h3><?php the_field("take_contact_title");?></h3>
                    <p><?php the_field("contact_email");?></p>
                    <p><?php the_field("contact_phone");?></p>
                </div>
            </div>
        </section>
    </main>

</html>

<?php get_footer(); ?>