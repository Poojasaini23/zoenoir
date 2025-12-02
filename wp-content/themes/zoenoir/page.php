<?php
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>


<div class="about-page-section">
    <div class="about-section-1">
        <div class="common-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <?php the_content();?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>