<?php get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


        <div class="container">
            <div class="row gospel-section-desc page-section">
                <div class="col-md-12 page-section-content">
                    <?php the_content(); ?>
                </div>
            </div>
        </div>

        <?php get_template_part("footer-bottom"); ?>



<?php endwhile;
endif; ?>
<?php get_footer() ?>