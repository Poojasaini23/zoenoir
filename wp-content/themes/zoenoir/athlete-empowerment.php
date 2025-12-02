<?php /* Template Name: Athlete Empowerment */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="athlete-empowerment-page-section about-page-section">
    <div class="about-section-1">
        <div class="common-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 mx-auto has-text-align-center">
                        <?php the_content();?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="athlete-section-2">
        <div class="common-section">
            <div class="container">
                <div class="row athlete-section-2-top">
                    <div class="col-md-8 mx-auto">
                        <h2><?php the_field('section_1_title'); ?></h2>
                    </div>
                </div>
                <div class="row athlete-section-2-bottom">
                    <div class="col-md-6 ml-auto athlete-section-2-left">
                        <div class="athlete-section-2-left-description">
                            <div class="index-section-2-left-desc">
                                <?php if (have_rows('section_1_repeater')) : ?>
                                <?php while (have_rows('section_1_repeater')) : the_row(); ?>
                                <div class="index-section-2-left-content">
                                    <div class="index-section-2-left-contents">
                                        <h3><?php the_sub_field('section_1_repeater_title'); ?></h3>
                                        <?php the_sub_field('section_1_repeater_content'); ?>
                                    </div>
                                </div>
                                <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 athlete-section-2-right">
                        <div class="athlete-section-2-right-description">
                            <?php
                                        $alt_text = get_field('section_1_image');

                                        if (!empty($alt_text)) : ?>
                            <img src="<?php echo esc_url($alt_text['url']); ?>"
                                title="<?php echo esc_attr($alt_text['title']); ?>"
                                alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                            <?php endif; ?>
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