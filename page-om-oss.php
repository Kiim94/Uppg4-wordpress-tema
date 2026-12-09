<?php
/*
Template Name: Om Oss
*/

get_header();
?>
<main>
    <section id="about-section">
        <h1>OM OSS</h1>
        <?php 
        //wpautop: ska göra mellanrum mellan stycken
        echo wpautop(esc_html(get_field("about_us_text")));
        ?>
    </section>
    <section id="team-section">
        <h2>MÖT VÅRT GÄNG</h2>
        <div id="team-grid">
            <article class="team-card">
                <?php
                $staff_img = get_field("staff_1_img");

                if ($staff_img): ?>

                    <img src="<?php echo esc_url($staff_img['url']); ?>" alt="<?php echo esc_attr($staff_img['alt']); ?>">
                <?php endif; ?>

                <div class="team-info">
                    <h3><?php echo esc_html(get_field('staff_1_name')); ?></h3>
                    <p><?php echo esc_html(get_field('staff_1_role')); ?></p>
                </div>
            </article>
            <article class="team-card">
                <?php
                $staff_img = get_field("staff_2_img");

                if ($staff_img): ?>

                    <img src="<?php echo esc_url($staff_img['url']); ?>" alt="<?php echo esc_attr($staff_img['alt']); ?>">
                <?php endif; ?>

                <div class="team-info">
                    <h3><?php echo esc_html(get_field('staff_2_name')); ?></h3>
                    <p><?php echo esc_html(get_field('staff_2_role')); ?></p>
                </div>
            </article>
            <article class="team-card">
                <?php
                $staff_img = get_field("staff_3_img");

                if ($staff_img): ?>

                    <img src="<?php echo esc_url($staff_img['url']); ?>" alt="<?php echo esc_attr($staff_img['alt']); ?>">
                <?php endif; ?>

                <div class="team-info">
                    <h3><?php echo esc_html(get_field('staff_3_name')); ?></h3>
                    <p><?php echo esc_html(get_field('staff_3_role')); ?></p>
                </div>
            </article>
        </div>
    </section>
    <section id="contact-section">

        <?php
        //tog bort html formuläret från innan
        while (have_posts()):
            the_post();
            the_content();
        endwhile; ?>

    </section>
</main>
<?php
get_footer()
    ?>