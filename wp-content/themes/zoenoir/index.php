<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="index-section">
    <div class="index-section-1">
        <div class="common-section">
            <div class="container">
                <div class="row index-section-1-top">
                    <div class="col-md-12">
                        <?php the_field("index_section_1_content");?>
                    </div>
                </div>
                <div class="row index-section-repeater">
                    <?php if (have_rows('index_section_1_repeater')) : ?>
                    <?php while (have_rows('index_section_1_repeater')) : the_row(); ?>
                    <div class="col-md-4 index-section-repeater-repeater-content">
                        <div class="index-section-repeater-description">
                            <?php
                                        $alt_text = get_sub_field('index_section_1_repeater_image');

                                        if (!empty($alt_text)) : ?>
                            <img src="<?php echo esc_url($alt_text['url']); ?>"
                                title="<?php echo esc_attr($alt_text['title']); ?>"
                                alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <div class="index-section-2">
        <div class="common-section">
            <div class="container">
                <div class="row index-section-2-description">
                    <div class="col-md-7 index-section-2-left">
                        <div class="index-section-2-left-description">
                            <div class="index-section-2-left-description-top">
                                <span><?php the_field('index_section_2_heading'); ?></span>
                                <h2><?php the_field('index_section_2_title'); ?></h2>
                                <?php the_field('index_section_2_content'); ?>
                            </div>
                            <div class="index-section-2-left-desc">
                                <?php $i=1; if (have_rows('index_section_2_repeater')) : ?>
                                <?php while (have_rows('index_section_2_repeater')) : the_row(); ?>
                                <div class="index-section-2-left-content">
                                    <div class="index-section-2-left-contents">
                                        <h3><?php the_sub_field('index_section_2_repeater_title'); ?></h3>
                                        <?php the_sub_field('index_section_2_repeater_content'); ?>
                                    </div>
                                </div>
                                <?php $i++; endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-5 index-section-2-right">
                        <div class="index-section-2-right-image">
                            <?php
                                        $alt_text = get_field('index_section_2_right_image');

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
        <div class="index-section-2-bg"></div>
    </div>

    <div class="index-section-3">
        <div class="common-section">
            <div class="container">
                <div class="row index-section-3-description">
                    <div class="col-md-5 index-section-3-left">
                        <div class="index-section-3-left-image">
                            <?php
                                        $alt_text = get_field('index_section_3_image');

                                        if (!empty($alt_text)) : ?>
                            <img src="<?php echo esc_url($alt_text['url']); ?>"
                                title="<?php echo esc_attr($alt_text['title']); ?>"
                                alt="<?php echo esc_attr($alt_text['caption']); ?>" />
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="col-md-7 index-section-3-right">
                        <div class="index-section-3-right-description">

                            <span><?php the_field('index_section_3_heading'); ?></span>
                            <h2><?php the_field('index_section_3_right_title'); ?></h2>
                            <?php the_field('index_section_3_right_content'); ?>

                            <?php
                                            $link = get_field('index_section_3_right_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                            <div class="home-button">
                                <a href="<?php echo esc_url($link_url); ?>"
                                    target="<?php echo esc_attr($link_target); ?>">
                                    <?php echo esc_html($link_title); ?>
                                </a>
                            </div>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="index-section-4">
        <div class="common-section">
            <div class="index-section-4-bg"
                style="background-image: url('<?php the_field('section_4_background_image'); ?>');">
                <img src="<?php the_field('section_4_background_image'); ?>" alt="" style="visibility: hidden; width: 100%;">
                <div class="index-section-4-description">
                    <div class="container">
                        <div class="row">
                            <div class="col-md-5 index-section-4-content">
                                <span><?php the_field('section_4_heading'); ?></span>
                                <h2><?php the_field('section_4_title'); ?></h2>
                                <?php the_field('section_4_content'); ?>

                                <?php
                                            $link = get_field('section_4_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                <div class="home-button">
                                    <a href="<?php echo esc_url($link_url); ?>"
                                        target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="index-section-5">
        <div class="common-section">
            <div class="container">
                <div class="row index-section-3-description">
                    <div class="col-md-6 index-section-5-left">
                        <div class="index-section-5-left-content">
                            <span><?php the_field('section_5_heading'); ?></span>
                            <h2><?php the_field('section_5_title'); ?></h2>
                            <?php the_field('section_5_content'); ?>

                            <div class="button-repeater">
                                <?php if (have_rows('section_5_button_repeater')) : ?>
                                <?php while (have_rows('section_5_button_repeater')) : the_row(); ?>
                                <?php
                                            $link = get_sub_field('section_5_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                                <div class="home-button">
                                    <a href="<?php echo esc_url($link_url); ?>"
                                        target="<?php echo esc_attr($link_target); ?>">
                                        <?php echo esc_html($link_title); ?>
                                    </a>
                                </div>
                                <?php endif; ?>
                                <?php endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 index-section-5-right">
                        <div class="index-section-5-right-image">
                            <?php
                                        $alt_text = get_field('section_5_image');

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