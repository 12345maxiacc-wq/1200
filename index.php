<?php
/**
 * The main template file
 *
 * This is the most generic template file in a WordPress theme
 * and one of the two required files for a theme (the other being style.css).
 * It is used to display a page when nothing more specific matches a query.
 * E.g., it puts together the home page when no home.php file exists.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package Calculation_Tools_Nest
 */

get_header();
?>

<div id="root">
    <div style="padding: 100px 20px; text-align: center; background: #f4f4f4;">
        <h1 style="font-family: sans-serif; color: #333;">Calculation Tools Nest</h1>
        <p style="font-family: sans-serif; color: #666;">The theme is active. If you see this, WordPress is working correctly.</p>
        <p style="font-family: sans-serif; color: #999;">The React application is loading...</p>
    </div>
</div>

<?php
/**
 * Minimal loop for WordPress compatibility
 */
if ( have_posts() ) :
    while ( have_posts() ) : the_post();
        // Content is handled by React
    endwhile;
endif;

get_footer();
