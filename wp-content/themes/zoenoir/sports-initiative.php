<?php /* Template Name: Sports Initiative */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="sports-initiative-page-section about-page-section">
    <div class="about-section-1">
        <div class="common-section">
            <div class="container">
                <div class="row women-empowerment-section-1-description">
                    <div class="col-md-8 mx-auto">
                        <h2 class="has-text-align-center"><?php the_field('section_1_title'); ?></h2>
                        <?php the_field('section_1_content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="women-empowerment-section-2 sports-initiative-section-2">
        <div class="common-section">
            <div class="container">
                <div class="row women-empowerment-section-2-description">
                    <div class="col-md-8 mx-auto">
                            <h2 class="has-text-align-center"><?php the_field('section_2_title'); ?></h2>

                        <div class="row sports-initiative-section-2-top">
                            <div class="col-md-8">
                                <?php the_field('section_2_content'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <img src="<?php the_field('section_2_image'); ?>" alt="" class="sports-initiative-section-2-img">
    </div>

    <div class="sports-initiative-section-3">
        <div class="common-section">
            <div class="container">
                <div class="row women-empowerment-section-3-description">
                    <div class="col-md-8 mx-auto">
                        <div class="row sports-initiative-section-3-desc">
                            <div class="col-md-8 ml-auto">
                                <?php the_field('section_3_content'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <img src="<?php the_field('section_3_image'); ?>" alt="" class="sports-initiative-section-3-img">
    </div>

</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>