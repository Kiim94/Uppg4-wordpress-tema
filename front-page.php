<?php
/*
Template Name: Start
*/

//hämtar header och placerar den överst på sidan
get_header(); ?>
<main>
    <section id="hero"
        style="background-image: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('<?php echo esc_url(get_header_image()); ?>');">

        <div class="hero-content">
            <p class="greeting"><?php echo esc_html(get_field("hero_greeting")); ?></p>
            <h1><?php echo esc_html(get_field("hero_title")); ?></h1>
            <p><?php echo esc_html(get_field('hero_description')); ?></p>
            <a href="<?php echo esc_url(get_field("hero_button_url")); ?>" class="btn-primary">
                <?php echo esc_html(get_field('hero_button_text')); ?></a>
        </div>

    </section>

    <section id="featured-start">
        <?php while (have_posts()) : the_post(); the_content(); endwhile;?>
        
    </section>
    <section id="find-us">
        <div>
            <h2>Hitta hit!</h2>
            <p>Välkommen till Nat20! Vi ser fram emot att träffa dig och prata spel!</p>
        </div>
        <div id="find-content">
            <div class="find-info">
                <h3><?php echo esc_html(get_field("address_title")); ?></h3>
                <p><?php echo esc_html(get_field("contact_address")); ?></p>
            </div>
            <div class="find-info">
                <h3><?php echo esc_html(get_field("opening_hours_title")); ?></h3>
                <p><?php
                //flera fält: nl2br() gör att det blir radbrytningar
                echo nl2br(esc_html(get_field("opening_hours"))); ?></p>
            </div>
            <div class="find-info">
                <h3><?php echo esc_html(get_field("take_contact_title")); ?></h3>
                <p><?php echo esc_html(get_field("contact_email")); ?></p>
                <p><?php echo esc_html(get_field("contact_phone")); ?></p>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>