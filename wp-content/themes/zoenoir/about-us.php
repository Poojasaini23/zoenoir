<?php /* Template Name: About Us */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="about-page-section">
    <div class="about-section-1">
        <div class="common-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 mx-auto">
                        <h2><?php the_field("section_1_title");?></h2>
                        <?php the_field("section_1_content");?>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="about-section-2">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <h2><?php the_field("section_2_title");?></h2>
                    <?php the_field("section_2_content");?>
                </div>
            </div>
        </div>
        <div class="about-section-2-bg"></div>
    </div>

    <div class="about-section-3">
        <div class="container">
            <div class="row about-section-3-description">
                <div class="col-md-8 mx-auto about-section-3-desc">
                    <div class="row about-section-3-content">
                        <div class="col-md-4 about-section-3-left">
                            <?php
                                        $alt_text = get_field('section_3_image');

                                        if (!empty($alt_text)) : ?>
                            <img src="<?php echo esc_url($alt_text['url']); ?>"
                                title="<?php echo esc_attr($alt_text['title']); ?>"
                                alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                            <?php endif; ?>
                        </div>
                        <div class="col-md-8 about-section-3-right">
                            <h2><?php the_field("section_3_title");?></h2>
                            <?php the_field("section_3_content");?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="about-section-4">
        <div class="container">
            <div class="row about-section-4-description">
                <div class="col-md-8 mx-auto">
                    <span><?php the_field("section_4_heading");?></span>
                    <h2><?php the_field("section_4_title");?></h2>
                    <?php the_field("section_4_content");?>
                </div>
            </div>
        </div>
    </div>

</div>

<?php get_template_part("footer-bottom");?>

<?php endwhile;
endif; ?>
<?php get_footer() ?>