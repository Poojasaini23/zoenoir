<!-- footer -->
<?php wp_footer();?>

<?php $option = get_field('footer_background_image_option_button');
  if ($option == "Show") { ?>
<div class="footer-bg-image-section">
    <div class="index-section-4-bg" style="background-image: url('<?php the_field('footer_background_image'); ?>');">
        <img src="<?php the_field('footer_background_image'); ?>" alt="" style="visibility: hidden; width: 100%;">
        <div class="index-section-4-description">
            <div class="container">
                <div class="row">
                    <div class="col-xl-5 col-lg-6 col-md-7 index-section-4-content">
                        <h2><?php the_field('footer_background_image_title'); ?></h2>
                        <?php the_field('footer_background_image_content'); ?>

                        <?php
                                            $link = get_field('footer_background_image_button');
                                            if ($link) :
                                                $link_url = $link['url'];
                                                $link_title = $link['title'];
                                                $link_target = $link['target'] ? $link['target'] : '_self';
                                            ?>
                        <div class="home-button">
                            <a href="<?php echo esc_url($link_url); ?>" target="<?php echo esc_attr($link_target); ?>">
                                <?php echo esc_html($link_title); ?>
                            </a>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <div class="footer-bg-gradient"></div>
    </div>
</div>

<?php } if ($option == "Hide") { ?>
<?php } ?>


<footer>

    <div class="footer-story-section">
        <div class="container">
            <div class="row">
                <div class="col-md-12 footer-story-section-content">
                    <h2><?php the_field('story_title', "options"); ?></h2>
                    <?php the_field('story_content', "options"); ?>

                    <?php
                                            $link = get_field('story_button', "options");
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

    <div class="footer-bg-section">
        <div class="container">
            <div class="row footer-top-section">
                <div class="col-md-12">
                    <?php the_field('footer_top_content', "options"); ?>
                </div>
            </div>
        </div>

        <div class="header-bottom-section">
            <hr>
            <a class="navbar-brand mr-auto rotate " href="<?php echo get_home_url(); ?>">
                <img src="<?php the_field("header_logo", "options"); ?>" alt="" />
            </a>
            <hr>
        </div>

        <div class="footer-center-section">
            <div class="container">
                <div class="row">
                    <div class="col-md-4 footer-menu-1 footer-menu-section">
                        <?php the_field("footer_left_content", "options"); ?>
                    </div>
                    <div class="col-md footer-menu-2 footer-menu-section">
                        <?php
                                    $defaults = array(
                                        'menu' => 'Footer Menu',
                                        'menu_class' => 'nav navbar-nav',
                                    );
                                    wp_nav_menu($defaults);
                                ?>
                    </div>
                    <div class="col-md footer-menu-3 footer-menu-section">
                        <?php
                                    $defaults = array(
                                        'menu' => 'footer menu 1',
                                        'menu_class' => 'nav navbar-nav',
                                    );
                                    wp_nav_menu($defaults);
                                ?>
                    </div>
                    <div class="col-md footer-menu-4 footer-menu-section">
                        <?php
                                    $defaults = array(
                                        'menu' => 'footer menu 2',
                                        'menu_class' => 'nav navbar-nav',
                                    );
                                    wp_nav_menu($defaults);
                                ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-bottom-section">
        <div class="container">
            <div class="row footer-bottom-section-description">
                <div class="col-md-6 footer-bottom-section-left">
                    <?php the_field("copyright_content", "options"); ?>
                </div>
                <div class="col-md-6 footer-bottom-section-right">
                    <?php the_field("footer_right_content", "options"); ?>
                </div>
            </div>
        </div>
    </div>

</footer>

</body>

</html>