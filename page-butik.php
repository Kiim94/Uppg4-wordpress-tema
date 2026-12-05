<?php
get_header(); 
?>

<main>
        <section id="store-section">
            <div class="store-heading">
                <p class="greeting">VÅRT UTBUD</p>
                <h1>Butik</h1>
                <p>Utrustning till din nästa spelkväll</p>
            </div>
            <div class="store-filters">
                <button type="button">Alla</button>
                <button type="button">Tärningar</button>
                <button type="button">Miniatyrer</button>
                <button type="button">Rollspels-böcker</button>
                <button type="button">Tillbehör</button>
            </div>

            <div class="store-grid">
                <article class="store-card">
                    <h2>DND-tärningar</h2>
                    <p>Ett set med sex färgglada tärningar, med olika antal sidor</p>
                    <strong>149 kr</strong>
                    <button type="button">Lägg i varukorgen</button>
                </article>

                <article class="store-card">
                    <h2>Miniatyrer</h2>
                    <p>En grupp på 8 goblins som varje spelmästare behöver för att förgylla kampanjen.</p>
                    <p>Färger ingår ej.</p>
                    <strong>200 kr</strong>
                    <button type="button">Lägg i varukorgen</button>
                </article>

                <article class="store-card">
                    <h2>Cthulus sovmorgon - solo rollspelsbok</h2>
                    <p>Cthulu vaknar - men han har tagit sovmorgon idag. Din jobb är att se till att han vaknar på bra
                        humör.</p>
                    <strong>299 kr</strong>
                    <button type="button">Lägg i varukorgen</button>
                </article>
            </div>
        </section>
    </main>

    <?php get_footer(); ?>