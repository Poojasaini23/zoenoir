<?php /* Template Name: About Us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="about-section-1 index-section-4"
    style="background-image: url(<?php the_field("section_1_background_image");?>)">
    <img src="<?php the_field("section_1_background_image");?>" alt="" style="visibility: hidden; width: 100%;">
    <div class="about-section-1-description">
        <div class="container">
            <div class="row about-section-content">
                <div class="col-md-6 about-section-1-content">
                    <h2><?php the_field('section_1_title'); ?></h2>
                    <?php the_field('section_1_content'); ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container">
    <div class="row about-section-2 about-section-content">
        <div class="col-md-12">
            <h2><?php the_field("section_2_title");?></h2>
        </div>
        <div class="col-md-6 about-section-2-left">
            <?php the_field("section_2_left_content");?>
        </div>
        <div class="col-md-6 about-section-2-right">
            <?php the_field("section_2_right_content");?>
        </div>
    </div>
    <div class="row popup-section">
        <div class="col-md-10 mx-auto">
            <div class="email-cards section-3-image">
                <img src="<?php the_field("popup_image");?>" alt="">
                <div class="email-card-paly">
                    <a data-fancybox="" href="<?php the_field("popup_video");?>" class="glightbox play-btn"></a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php get_template_part("footer-bottom");?>

<?php endwhile;
endif; ?>
<?php get_footer() ?>