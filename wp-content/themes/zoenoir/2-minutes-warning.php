<?php /* Template Name: 2 Minute Warning */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="minute-warning-page-section about-page-section">
    <div class="about-section-1">
        <div class="common-section">
            <div class="container">
                <div class="row minutes-warning-section-1-description">
                    <div class="col-md-8 mx-auto sports-initiative-page-section">
                        <h2 class="has-text-align-center"><?php the_field('purpose_title'); ?></h2>
                        <?php the_field('purpose_content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="women-empowerment-section-2 minute-warning-section-2">
        <div class="common-section">
            <div class="container">
                <div class="row women-empowerment-section-2-description">
                    <div class="col-md-9 mx-auto">
                        <div class="minute-warning-section-2-top sports-initiative-page-section">
                            <h2 class="has-text-align-center"><?php the_field('our_promise_section_title'); ?></h2>
                            <?php the_field('our_promise_section_content'); ?>
                        </div>

                        <div class="minutes-warning-section-2-title sports-initiative-page-section">
                            <h2 class="has-text-align-center"><?php the_field('apart_title'); ?></h2>
                        </div>

                        <div class="row minutes-warning-2-description">
                            <div class="col-md-6 minutes-warning-2-title1">
                                <p><?php the_field('apart_heading1'); ?></p>
                            </div>

                            <div class="col-md-6 minutes-warning-2-title2">
                                <p><?php the_field('apart_heading2'); ?></p>
                            </div>
                            <hr>
                            <?php if (have_rows('apart_repeater')) : ?>
                            <?php while (have_rows('apart_repeater')) : the_row(); ?>
                            <div class="col-md-6 minutes-warning-2-content">
                                <p><?php the_sub_field('apart_repeater_content'); ?></p>
                            </div>
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="2-minutes-warning-image">
        <img src="<?php the_field('full_width_image'); ?>" alt="">
    </div>

    <div class="2-minutes-warning-section-3">
        <div class="common-section">
            <div class="container">
                <div class="row 2-minutes-warning-section-3-description">
                    <div class="col-md-8 mx-auto sports-initiative-page-section">
                        <h2 class="has-text-align-center"><?php the_field('impact_title'); ?></h2>

                        <div class="2-minutes-warning-section-3-desc">
                            <?php if (have_rows('impact_repeater')) : ?>
                            <?php while (have_rows('impact_repeater')) : the_row(); ?>
                            <div class="2-minutes-warning-section-3-content">
                                <div class="2-minutes-warning-section-3-data">
                                    <h3><?php the_sub_field('impact_repeater_title'); ?></h3>
                                    <?php the_sub_field('impact_repeater_content'); ?>
                                </div>
                            </div>
                            <?php endwhile; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="2-minutes-warning-section-4">
        <div class="common-section">
            <div class="container">
                <div class="row 2-minutes-warning-section-4-description">
                    <div class="col-md-8 mx-auto">
                        <?php the_field('bottom_content'); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>