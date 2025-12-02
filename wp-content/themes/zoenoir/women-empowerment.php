<?php /* Template Name: Women Empowerment */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="women-empowerment-page-section about-page-section">
    <div class="about-section-1">
        <div class="common-section">
            <div class="container">
                <div class="row women-empowerment-section-1-description">
                    <div class="col-md-8 mx-auto has-text-align-center">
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
                    <div class="col-md-9 mx-auto">

                        <div class="women-empowerment-section-3-top-content">
                            <?php the_field('section_2_top_content'); ?>
                            <h2><?php the_field('section_2_top_title'); ?></h2>
                        </div>

                        <div class="row women-empowerment-section-3-data">
                            <div class="col-md-4 women-empowerment-section-3-left">
                                <?php
                                        $alt_text = get_field('section_2_left_image');

                                        if (!empty($alt_text)) : ?>
                                <img src="<?php echo esc_url($alt_text['url']); ?>"
                                    title="<?php echo esc_attr($alt_text['title']); ?>"
                                    alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8 women-empowerment-section-3-right">
                                <div class="women-empowerment-section-3-right-desc">
                                    <?php the_field('section_2_right_content'); ?>
                                </div>
                            </div>
                        </div>

                        <div class="women-empowerment-section-3-bottom-content">
                            <?php the_field('section_2_bottom_content'); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>