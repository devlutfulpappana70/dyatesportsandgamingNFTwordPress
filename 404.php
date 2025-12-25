<?php
/**
 * The template for displaying 404 Error page
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package dyat
 */

get_header();
$get_404_options_value = Dyat_Group_Fields_Value::get_404_options_value();
$error_bg = cs_get_option('error_bg');
?>

    <div id="primary" class="content-area error_page_content_area padding-top-110 padding-bottom-110">
        <main id="main" class="site-main">
            <!-- error area start -->
            <div class="error-area">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="error-area-inner text-center">
                                <h3>error page</h3>
                                <?php if($error_bg['url']) : ?>
                                    <div class="thumb">
                                        <img src="<?php echo esc_url($error_bg['url'], 'dyat'); ?>" alt="img">
                                    </div>
                                <?php else : ?>
                                    <h1 class="error-title"><?php echo esc_html('404', 'dyat'); ?></h1>
                                <?php endif; ?>
                                <h4><?php echo esc_html('page not found', 'dyat'); ?></h4>
                                <p class="px-xl-5">
                                    <?php echo esc_html('This standard HTTP error message code signals the website you were trying to reach couldnt be found on the server.', 'dyat'); ?>
                                </p>
                                <div class="btn-box d-inline-block">
                                    <a class="btn btn-main" href="<?php echo esc_url(home_url('/')); ?>">
                                        <span>
                                            <span><?php echo esc_html($get_404_options_value['btn_text']); ?></span>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main><!-- #main -->
    </div><!-- #primary -->

<?php
get_footer();
