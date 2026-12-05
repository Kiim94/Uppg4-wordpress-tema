<?php
get_header();
?>
<main>
        <section id="about-section">
            <h1>OM NAT20</h1>
            <p>Vi är en spelbutik som älskar rollspel, figurspel och brädspel. Vårt mål är att erbjuda noggrannt utvalda
                produkter av hög kvalitet som förgyller varje äventyr och spelkväll.</p>
            <p>Sedan starten 2015 har vi arbetat för att skapa en plats där människor kan träffas, inspireras och
                upptäcka nya världar tillsammans. För oss handlar spel om så mycket mer än bara själva spelet - det
                handlar om gemenskap.
            </p>
            <p>I butiken hittar du ett gäng passionerade nördar med erfarenhet av allt från klassiska bordrollspel och
                målning
                av miniatyrer till de senaste brädspelen. Oavsett om du är en erfaren Dungeon Master eller helt ny inom
                hobbyn hjälper vi dig att hitta rätt
                bland tärningar, regelböcker och kanske ditt framtida favoritspel. Välkommen in och snacka spel med oss!
            </p>
        </section>
        <section id="team-section">
            <h2>MÖT VÅRT GÄNG</h2>
            <div id="team-grid">
                <article class="team-card">
                    <img src="/images/vince-fleming-person1.jpg" alt="Medlem i personalen">
                    <div class="team-info">
                        <h3>Vincent Trygg</h3>
                        <p>Butiksägare och grundare sedan 2015</p>
                    </div>
                </article>
                <article class="team-card">
                    <img src="/images/vicky-hladynets-person2.jpg" alt="Medlem i personalen">
                    <div class="team-info">
                        <h3>Anton Andersson</h3>
                        <p>Butiksansvarig sedan 2018.</p>
                    </div>
                </article>
                <article class="team-card">
                    <img src="/images/jake-kling-person3.jpg" alt="Medlem i personalen">
                    <div class="team-info">
                        <h3>Susanna Klang</h3>
                        <p>Butiksmedarbetare sedan 2020.</p>
                    </div>
                </article>
            </div>
        </section>
        <section id="contact-section">
            <h2>KONTAKTA OSS</h2>
            <p>Har du frågor om våra produkter, eller vill du lämna feedback till oss? Lämna gärna ett meddelande här!
            </p>
            <form id="form">
                <div class="form-group">
                    <label for="name">Namn:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">E-post:</label>
                    <input type="email" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="message">Meddelande:</label>
                    <textarea name="message" id="message" required></textarea>
                </div>
                <button type="submit">Skicka meddelande ➤</button>
            </form>

        </section>
    </main>
    <?php
get_footer()
?>