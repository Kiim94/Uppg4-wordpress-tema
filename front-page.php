<?php 
//hämtar header och placerar den överst på sidan
get_header(); ?>
    <main>
        <section id="hero" style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url(
        '<?php echo esc_url(get_header_image()); ?>">
            <div class="hero-content">
                <p class="greeting">DITT ÖDE AVGÖRS MED ETT TÄRNINGSKAST</p>
                <h1>SAMLAS. SPELA. ÄVENTYRA</h1>
                <p>Upptäck tärningar, miniatyrer och tillbehör som gör ditt nästa rollspelsäventyr oförglömligt.</p>
                <a href="<?php echo esc_url(home_url("/butik/"));?>" class="btn-primary">Utforska vårt utbud i butiken</a>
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
                    <h3>Vår adress:</h3>
                    <p>Spelgatan 123, 800 00 FantasyStaden</p>
                </div>
                <div class="find-info">
                    <h3>Öppettider:</h3>
                    <p>Måndag-Fredag: 10:00-18:00</p>
                    <p>Lördag: 10:00-15:00</p>
                    <p>Söndag: Stängt</p>
                </div>
                <div class="find-info">
                    <h3>Kontakta oss:</h3>
                    <p>Telefon: 012-345 67 89</p>
                    <p>E-post: fake@nat20.se</p>
                </div>
            </div>
        </section>
    </main>

</html>

<?php get_footer(); ?>