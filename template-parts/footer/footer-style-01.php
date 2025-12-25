<?php
/**
 * Footer Style 01
 * @package dyat
 * @since 1.0.0
 */

$footer_two_copyright_text = !empty(cs_get_option('footer_two_copyright_text')) ? cs_get_option('footer_two_copyright_text') : esc_html__('© Dyat 2024 All Rights Reserved', 'dyat');
$footer_two_copyright_text = str_replace('{copy}', '&copy;', $footer_two_copyright_text);
$footer_two_copyright_text = str_replace('{year}', date('Y'), $footer_two_copyright_text);
$footer_two_bg_image = cs_get_option('footer_two_bg_image');
$footer_two_menu_image = cs_get_option('footer_two_menu_image');
$footer_phone = cs_get_option('footer_phone');
$footer_email = cs_get_option('footer_email');


    if(!empty($footer_two_bg_image['url'])){ ?>
    <footer class="footer-area footer-area-2 text-center bg-cover" style="background-image: url('<?php echo esc_attr($footer_two_bg_image['url']); ?>');">
    <?php }else { ?>
        <footer class="footer-area footer-style-2 bg-gray box-shadow-none">
    <?php } ?>
        <div class="container">
            <div class="footer-top">
                <?php
                    $footer_two_logo = cs_get_option('footer_two_logo');
                    if (has_custom_logo() && empty($footer_two_logo['id'])) {
                        the_custom_logo();
                    } elseif (!empty($footer_two_logo['id'])) {
                        printf('<a class="footer-logo" href="%1$s"><img src="%2$s" alt="%3$s"/></a>', esc_url(get_home_url()), $footer_two_logo['url'], $footer_two_logo['alt']);
                    } else {
                        printf('<a class="site-title" href="%1$s">%2$s</a>', esc_url(get_home_url()), esc_html(get_bloginfo('title')));
                    }
                ?>
                <p><?php echo esc_html($footer_phone, 'dyat'); ?><span><?php echo esc_html($footer_email, 'dyat'); ?></span></p>
                <?php if ( has_nav_menu( 'footer-menu' ) ){ ?>
                    <?php wp_nav_menu(array(
                        'theme_location' => 'footer-menu',
                    )); ?>     
                <?php } ?>
                <img src="<?php echo esc_attr($footer_two_menu_image['url']); ?>" alt="img">
            </div>
            <div class="copy-right-area pb-4">
                <p class="copyright p-0 m-0"><?php echo wp_kses($footer_two_copyright_text, dyat()->kses_allowed_html(array('a')));?></p>
            </div>
        </div>
    </footer>
