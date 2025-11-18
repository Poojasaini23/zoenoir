<!doctype html>
<html <?php language_attributes(); ?> class="no-js">

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <title><?php wp_title(''); ?><?php if (wp_title('', false)) {
            echo ' :';
        } ?> <?php bloginfo('name'); ?></title>

    <link href="//www.google-analytics.com" rel="dns-prefetch">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_ico', 'option'); ?>">
    <link rel="shortcut icon" href="<?php echo $logo_image = get_field('favicon_icon', 'option'); ?>">

    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width,initial-scale=1.0">
    <meta name="description" content="<?php bloginfo('description'); ?>">
    <meta name="theme-color" content="#db6237">
    <meta name="format-detection" content="telephone=no">

    <script type="text/javascript" src="<?php bloginfo('template_url'); ?>/js/wow.min.js"></script>
    <script>
    new WOW().init({
        mobile: false
    });
    </script>
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/animate.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/bootstrap.min.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/slick-theme.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory');?>/css/jquery.fancybox.css" />
    <link rel="stylesheet" type="text/css" href="<?php bloginfo('template_directory'); ?>/css/style.css?v=1.3" />

    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.8.1/css/all.css"
        integrity="sha384-50oBUHEmvpQ+1lW4y57PTFmhCaXp0ML5d60M1M7uH2+nqUivzIebhndOJK28anvf" crossorigin="anonymous">

    <link
        href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i&display=swap"
        rel="stylesheet">

    <?php wp_head(); ?>

    <style>
    <?php echo get_field('css_text_area', 'option');
    ?>
    </style>
</head>

<body <?php body_class(); ?>>
    <a id="back-to-top" class="" href="#"><i class="fa fa-angle-up"></i></a>
    <header>
        <div class="container">
            <nav class="navbar navbar-expand-lg navbar-light">
                <div class="row w-100 mx-0">
                    <div class="col-md-6 px-0">
                        <div class="header-left-text">
                            <?php the_field("header_text", "options");?>
                        </div>
                    </div>
                    <div class="col-md-6 pl-5 pr-0">
                        <input type="checkbox" id="toggle" style="display:none;">
                        <label class="toggle-btn toggle-btn__cross" for="toggle" style="display:none;">
                            <div class="cross-btn-image">
                                <div class="bar"></div>
                                <div class="bar"></div>
                                <div class="bar"></div>
                            </div>
                        </label>

                        <div class="navbar-collapse collapse " id="navbarMobile">
                            <div class="navbar_content">
                                <?php
                                    $defaults = array(
                                        'menu' => 'header menu',
                                        'menu_class' => 'nav navbar-nav',
                                    );
                                    wp_nav_menu($defaults);
                                ?>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>


        <div class="header-bottom-section">
            <hr>
            <a class="navbar-brand mr-auto rotate " href="<?php echo get_home_url(); ?>">
                <img src="<?php the_field("header_logo", "options"); ?>" alt="" />
            </a>
            <hr>
        </div>

    </header>


    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <?php $option = get_field('header_option_button');

                $banner = get_field('header_banner');
                if ($banner == "" || $banner == null || $banner == false) {
                    $banner = get_field('default_banner', "option");
                }
                ?>
    <?php if ($option == "Image") { ?>

    <div class="header-banner" style="background-image: url(<?php echo $banner ?>)">
        <img src="<?php echo $banner ?>" alt="" style="visibility: hidden; width: 100%;">
        <div class="header-fade-top"></div>
        <div class="header-banner-description">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 mx-auto">

                        <?php if (get_field('header_heading')) : ?>
                        <span><?php the_field('header_heading'); ?></span>
                        <?php endif; ?>

                        <?php if (get_field('header_title')) : ?>
                        <h1><?php the_field('header_title'); ?></h1>
                        <?php endif; ?>

                        <?php if (get_field('header_content')) : ?>
                        <p><?php the_field('header_content'); ?></p>
                        <?php endif; ?>

                        <?php
                                            $link = get_field('header_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                        <div class="home-button-orange">
                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                <?php echo esc_html($link_title); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-fade"></div>
    </div>


    <?php }
                if ($option == "Video MP4") { ?>
    <div class="header-banner-video" style="background-image: url(<?php the_field('default_banner', "option"); ?>)">
        <video autoplay muted loop playsinline preload="auto" id="myVideo"
            poster="<?php the_field("header_video_mp4"); ?>">
            <source src="<?php the_field("header_video_mp4"); ?>" type="video/mp4">
        </video>
        <div class="header-fade-top"></div>
        <div class="header-banner-description">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 mx-auto">

                        <?php if (get_field('header_heading')) : ?>
                        <span><?php the_field('header_heading'); ?></span>
                        <?php endif; ?>

                        <?php if (get_field('header_title')) : ?>
                        <h1><?php the_field('header_title'); ?></h1>
                        <?php endif; ?>

                        <?php if (get_field('header_content')) : ?>
                        <p><?php the_field('header_content'); ?></p>
                        <?php endif; ?>

                        <?php
                                            $link = get_field('header_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                        <div class="home-button-orange">
                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                <?php echo esc_html($link_title); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-fade"></div>
    </div>
    <?php }

     if ($option == "Video URL") { ?>
    <div class="header-banner-video header-banner-video-url"
        style="background-image: url(<?php the_field("default_banner", "option"); ?>)">
        <?php 
                    // Extract video ID from the full YouTube URL
                    $youtube_url = get_field("header_video_url");
                    preg_match("/[\\?\\&]v=([^\\?\\&]+)/", $youtube_url, $matches);
                    $video_id = $matches[1] ?? '';
                    ?>
        <?php if ($video_id) : ?>
        <iframe
            src="https://www.youtube.com/embed/<?php echo $video_id; ?>?autoplay=1&mute=1&controls=0&loop=1&playlist=<?php echo $video_id; ?>&modestbranding=1&showinfo=0&rel=0&disablekb=1"
            frameborder="0" allow="autoplay; encrypted-media" allowfullscreen>
        </iframe>
        <?php endif; ?>

        <img src="<?php the_field("default_banner", "option"); ?>" alt="" style=" width: 100%; visibility:hidden;">
        <div class="header-fade-top"></div>
        <div class="header-banner-description">
            <div class="container">
                <div class="row">
                    <div class="col-md-8 mx-auto">

                        <?php if (get_field('header_heading')) : ?>
                        <span><?php the_field('header_heading'); ?></span>
                        <?php endif; ?>

                        <?php if (get_field('header_title')) : ?>
                        <h1><?php the_field('header_title'); ?></h1>
                        <?php endif; ?>

                        <?php if (get_field('header_content')) : ?>
                        <p><?php the_field('header_content'); ?></p>
                        <?php endif; ?>

                        <?php
                                            $link = get_field('header_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                        <div class="home-button-orange">
                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                <?php echo esc_html($link_title); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="header-fade"></div>
    </div>
    <?php } 
               if ($option == "Slider") { ?>
    <div class="header-slider">
        <?php if (have_rows('header_slider')) : ?>
        <?php while (have_rows('header_slider')) : the_row(); ?>
        <div class="header-slider-image">
            <?php
                                                $alt_text = get_sub_field('header_slider_image');

                                                if (!empty($alt_text)) : ?>
            <img src="<?php echo esc_url($alt_text['url']); ?>" title="<?php echo esc_attr($alt_text['title']); ?>"
                alt="<?php echo esc_attr($alt_text['caption']); ?>" />
            <?php endif; ?>
            <div class="header-fade-top"></div>
            <div class="header-banner-description">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 mx-auto">

                            <?php if (get_field('header_heading')) : ?>
                            <span><?php the_field('header_heading'); ?></span>
                            <?php endif; ?>

                            <?php if (get_field('header_title')) : ?>
                            <h1><?php the_field('header_title'); ?></h1>
                            <?php endif; ?>

                            <?php if (get_field('header_content')) : ?>
                            <p><?php the_field('header_content'); ?></p>
                            <?php endif; ?>

                            <?php
                                            $link = get_field('header_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                            <div class="home-button-orange">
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
            <div class="header-fade"></div>
        </div>
        <?php endwhile; ?>
        <?php endif; ?>
    </div>
    <?php }
                if ($option == "Hide") { ?>
    <?php } ?>
    <?php endwhile;
        endif; ?>