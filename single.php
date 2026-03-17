<?php get_header(); ?>

<div class="container" style="max-width: 800px; margin: 40px auto; padding: 20px;">

    <?php
    if (have_posts()) :
        while (have_posts()) : the_post();
    ?>

        <article>

            <h1 style="margin-bottom: 20px;">
                <?php the_title(); ?>
            </h1>

            <div style="margin-bottom: 20px; color: gray;">
                Posted on <?php the_date(); ?>
            </div>

            <div>
                <?php the_content(); ?>
            </div>

            <!-- ✅ ADS FIX (Customizer wala use ho raha hai) -->
            <?php if (get_theme_mod('ctn_ad_end_post')) : ?>
                <div style="margin-top:30px; text-align:center;">
                    <?php echo get_theme_mod('ctn_ad_end_post'); ?>
                </div>
            <?php endif; ?>

        </article>

    <?php
        endwhile;
    endif;
    ?>

</div>

<?php get_footer(); ?>