<?php
/**
 * Theme Default Footer
 * @package dyat
 * @since 1.0.0
 */

$copyright_text = !empty(cs_get_option('copyright_text')) ? cs_get_option('copyright_text'): esc_html__('© Dyat 2024 All Rights Reserved','dyat');
$copyright_text = str_replace('{copy}','&copy;',$copyright_text);
$copyright_text = str_replace('{year}',date('Y'),$copyright_text);

$footer_shortcode = cs_get_option('footer_shortcode');
$footer_one_bg_image = cs_get_option('footer_one_bg_image');
$footer_payment_image = cs_get_option('footer_payment_image');

$footer_shortcode_class = '';
if (!empty($footer_shortcode)) {
    $footer_shortcode_class = 'footer-top-space';
};

if(!empty($footer_shortcode)){
    echo do_shortcode($footer_shortcode);
}

if(!empty($footer_one_bg_image['url'])){ ?>
   <footer class="footer-area footer-area-1 mt--35 <?php echo esc_attr($footer_shortcode_class); ?>" style="background-image: url('<?php echo esc_attr($footer_one_bg_image['url']); ?>');">
<?php }else { ?>
    <footer class="footer-style bg-cover <?php echo esc_attr($footer_shortcode_class); ?>">
<?php } ?>
    <div class="container">
        <?php get_template_part('template-parts/content/footer-widget'); ?>
    </div>
    <div class="footer-bottom">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 align-self-center">
                    <?php
                        echo wp_kses($copyright_text, dyat()->kses_allowed_html(array('a')));
                    ?>
                </div>
                <?php if($footer_payment_image) : ?>
                    <div class="col-lg-6 text-lg-end mt-md-0 mt-2">
                        <img src="<?php echo esc_attr($footer_payment_image['url']); ?>" alt="img">
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</footer>

