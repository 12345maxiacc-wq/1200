<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header style="padding:20px; display:flex; justify-content:space-between; align-items:center;">

    <!-- LOGO / SITE NAME -->
    <div class="site-branding">
        <?php 
        if (has_custom_logo()) {
            the_custom_logo();
        } else {
            echo '<h1>' . get_theme_mod('ctn_site_name', get_bloginfo('name')) . '</h1>';
        }
        ?>
    </div>

    <!-- MENU -->
    <nav>
        <?php
        wp_nav_menu(array(
            'theme_location' => 'primary',
            'container' => false
        ));
        ?>
    </nav>

</header>