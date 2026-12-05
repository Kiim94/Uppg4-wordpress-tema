<!DOCTYPE html>

<html <?php
//ange språk för dokumentet från wordpress 
language_attributes(); ?>>

<head>
    <meta charset="<?php

    //anger teckenkodning, vanligtvis UTF-8
    bloginfo("charset"); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <?php
    //wp_head() = ger wordpress o plugins möjlighet att lägga till kod i sidans head. Utan kanske inte wordpress sidan/sidorna fungerar som de ska
    wp_head(); ?>
</head>

<body <?php
//öppnar sidans body. Gör så wordpress kan lägga till css klasser automatiskt
//t.ex. <body class="start home">. Home är wordpress eget
body_class(); ?>>
    <?php
    //wordpress hook. Gör möjlighet för wordpress + plugins att lägga till sådant som behöver köras efter <body>
    //t.ex. göra sidan mer tillgänglig
    wp_body_open(); ?>

    <!--klistrat in header del från statisk webbplats. justera länkar och bilder-->
    <header id="site-header">

            <?php
            if (has_custom_logo()) {
                the_custom_logo();
            } else {
                ?>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                    <img src="<?php echo esc_url(
                        get_theme_file_uri('/images/dice-icon-redone.png')
                    ); ?>" alt="">
                    <span>Nat20</span>
                </a>
                <?php
            }
            ?>

            <button class="menu-toggle">
                <span></span>
                <span></span>
                <span></span>
            </button>

            <nav id="main-meny">
                <ul>
                    <li><a href="<?php echo esc_url(home_url("/")); ?>">Start</a></li>
                    <li><a href="<?php echo esc_url(home_url("/butik/")); ?>">Butik</a></li>
                    <li><a href="<?php echo esc_url(home_url("/nyheter/")); ?>">Nyheter</a></li>
                    <li><a href="<?php echo esc_url(home_url("/om-oss/")); ?>">Om oss</a></li>
                </ul>
            </nav>
    </header>