<!DOCTYPE html>

<html <?php 
//ange språk för dokumentet från wordpress 
language_attributes(); ?>>

<head>
    <meta charset="<?php 

    //anger teckenkodning, vanligtvis UTF-8
    bloginfo("charset"); ?>">
    <meta name="viewport" content="width=device-width" initial-scale="1.0">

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
        <a href="<?php 
        
        //esc_url är en wordpress php som kontrollerar en url så den är säker
        //home_url("/") ersätter vanliga index.html. Kan döpa detta till lite vad man vill, men för startsida är / bäst
        echo esc_url(home_url("/"));?>" class="logo">

            <img src="<?php 
            
            //get_template_directory_uri() = wordpress funktion. Hämtar url till till nat20's tema mapp. hämtar här bilden
            echo esc_url(get_template_directory_uri() . "/images/dice-icon-redone.png"); ?>" alt="">
            <span>Nat20</span>
        </a>

        <button class="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </button>

        <nav id="main-meny">
            <ul>
                <li><a href="<?php echo esc_url(home_url("/")); ?>" class="active">Start</a></li>
                <li><a href="<?php echo esc_url(home_url("/butik")); ?>">Butik</a></li>
                <li><a href="<?php echo esc_url(home_url("/nyheter")); ?>">Nyheter</a></li>
                <li><a href="<?php echo esc_url(home_url("/om-oss")); ?>">Om oss</a></li>
            </ul>
        </nav>
    </header>
</body>
</html>