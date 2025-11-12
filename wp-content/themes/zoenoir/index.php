<?php /* Template Name: Home page */
get_header(); ?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<div class="index-header-banner" style="background-image: url(<?php the_field('header_banner'); ?>)">
    <img src="<?php the_field('header_banner'); ?>" alt="" style="visibility: hidden; width: 100%;">
    <div class="index-banner-heading">
        <div class="container">
            <div class="row">
                <div class="col-md-8 mx-auto">
                    <h1><?php the_field('header_title'); ?></h1>
                    <?php the_field('header_content'); ?>
                    <?php
                                            $link = get_field('header_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                    <div class="home-button-white">
                        <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                            <?php echo esc_html($link_title); ?>
                        </a>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="index-section">
    <div class="index-section-1">
        <div class="common-section">
            <div class="container">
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
                    <div class="col-md-6 index-section-2-left">
                        <div class="index-section-2-left-description">
                            <img src="<?php the_field('index_section_2_left_image'); ?>" alt="">
                            <div class="index-section-2-left-desc">
                                <?php $i=1; if (have_rows('index_section_2_repeater')) : ?>
                                <?php while (have_rows('index_section_2_repeater')) : the_row(); ?>
                                <div class="index-section-2-left-content">
                                    <div class="index-section-2-left-content">
                                        0<?php echo $i;?>
                                    </div>
                                    <div class="index-section-2-left-contents">
                                        <h2><?php the_sub_field('index_section_2_repeater_title'); ?></h2>
                                        <?php the_sub_field('index_section_2_repeater_content'); ?>
                                    </div>
                                </div>
                                <?php $i++; endwhile; ?>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 index-section-2-right">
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
    </div>

    <div class="index-section-3">
        <div class="common-section">
            <div class="container">
                <div class="row index-section-3-description">
                    <div class="col-md-6 index-section-3-left">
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
                    <div class="col-md-6 index-section-3-right">
                        <div class="index-section-3-right-description">
                            <img src="<?php the_field('index_section_3_right_image'); ?>" alt="">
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

</div>

<?php endwhile;
endif; ?>
<?php get_footer() ?>