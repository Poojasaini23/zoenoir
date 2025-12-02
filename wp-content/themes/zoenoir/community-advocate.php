<?php /* Template Name: Community Advocate */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="community-advocate-page-section about-page-section">
    <div class="about-section-1">
        <div class="common-section">
            <div class="container">
                <div class="row women-empowerment-section-1-description">
                    <div class="col-md-9 mx-auto has-text-align-center">
                        <span><?php the_field('section_1_heading'); ?></span>
                        <h2><?php the_field('section_1_title'); ?></h2>
                        <?php the_field('section_1_content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="women-empowerment-section-2">
        <div class="common-section">
            <div class="container">
                <div class="row women-empowerment-section-2-description">
                    <div class="col-md-8 mx-auto">
                        <?php the_content();?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="women-empowerment-section-3">
        <div class="common-section">
            <div class="container">
                <div class="row women-empowerment-section-3-description">
                    <div class="col-md-8 mx-auto">
                        <?php the_field('section_2_content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="community-advocate-bg-section footer-bg-image-section">
    <div class="index-section-4-bg" style="background-image: url('<?php the_field('section_3_background_image'); ?>');">
        <img src="<?php the_field('section_3_background_image'); ?>" alt="" style="visibility: hidden; width: 100%;">
        <div class="index-section-4-description">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-md-10 index-section-4-content">
                        <div class="women-empowerment-section-1-description">
                            <span><?php the_field('section_3_heading'); ?></span>
                        </div>
                        <h2><?php the_field('section_3_title'); ?></h2>
                        <?php the_field('section_3_content'); ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bg-gradient"></div>
    </div>
</div>


<?php endwhile;
endif; ?>
<?php get_footer() ?>