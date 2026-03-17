<?php
/**
 * The front page template file
 *
 * @package Calculation_Tools_Nest
 */

get_header();
?>

<div id="root"></div>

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
