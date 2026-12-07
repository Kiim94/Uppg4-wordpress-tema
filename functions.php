
<?php

/*===========================
    GRUNDLÄGGANDE SUPPORT
============================*/
//setup för temat för nat20
function nat20_setup(){

//lägg till stöd för att Wordpress kan hantera sidors titel
    add_theme_support('title-tag'); 

    //stöd för thumbnails
    add_theme_support('post-thumbnails');

    //stöd för logotyp - kunna byta ut osv
    add_theme_support('custom-logo');

    //stöd för header/banner
    add_theme_support("custom-header", array(
        "width" => 1200,
        "height" => 400,
        "flex-height" => true,
        "flex-width" => true,
        "header-text" => false
    ));

    //stöd för html5
    add_theme_support('html5', array('gallery', 'caption', 'style', 'script'));
}

//add_action: koppla funktion till wordpress-hook. 
//after_setup_theme: körs när temat har laddats, därefter körs funktionen nat20_setup.
add_action('after_setup_theme', 'nat20_setup');

/*========================
    CSS + JS
=========================*/

//ladda in css
function nat20_styles(){
    //wp_enqueue_style - wordpress funktion för att ladda css
    //nat20-style - namnet för stilmallen, kan heta vad som helst
    //get_stylesheet_uri() - hämtar adressen till temats style.css
    //array() - filen har inga beroenden
    wp_enqueue_style('nat20-style', get_theme_file_uri('/css/style.css'), array(), '1.0');
}

//koppla function till hooken wp_enqueue_scripts
add_action('wp_enqueue_scripts', 'nat20_styles');


//samma för js
function nat20_scripts(){
    wp_enqueue_script('nat20-script', get_theme_file_uri('/js/main.js'), array(), '1.0', true);
}

add_action('wp_enqueue_scripts', 'nat20_scripts');

/*==================================
        MENUS
===============================*/

//registrera meny
function nat20_register_menus(){
    register_nav_menus(array(
        'main-menu' => 'Huvudmeny'
    ));
}

add_action('after_setup_theme', 'nat20_register_menus');

/*====================
    WIDGETs
=====================*/
function nat20_widgets_init(){
    register_sidebar(array(
    "name" => "Sidfot",
    "id" => "footer-widget",
    "description" => "Widgetområde i sidfoten",
    "before_widget" => "<div class='footer-widget'>",
    "after_widget" => "</div>",
    "before_title" => "<h3>",
    "after_title" => "</h3>")
    );
}

add_action("widgets_init", "nat20_widgets_init");