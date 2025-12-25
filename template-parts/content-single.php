<?php
/**
 * Template part for displaying single post
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dyat
 */

$dyat = dyat();
$post_meta = get_post_meta(get_the_ID(), 'dyat_post_gallery_options', true);
$post_meta_gallery = isset($post_meta['gallery_images']) && !empty($post_meta['gallery_images']) ? $post_meta['gallery_images'] : '';
$post_single_meta = Dyat_Group_Fields_Value::post_meta('blog_single_post');
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('blog-single-content-wrap'); ?>>
    <?php
    if (has_post_thumbnail() || !empty($post_meta_gallery)):
        $get_post_format = get_post_format();
        if ('video' == $get_post_format || 'gallery' == $get_post_format) {
            get_template_part('template-parts/content/thumbnail', $get_post_format);
        } else {
            get_template_part('template-parts/content/thumbnail');
        }
    endif;
    ?>
    <div class="details-page-content">
        <div class="entry-content">
            <?php if ('post' == get_post_type()): ?>
                <?php if ($post_single_meta['posted_category']): ?>
                <?php endif; ?>
                <ul class="post-meta">
                    <?php if ($post_single_meta['posted_by']): ?>
                        <li>
                            <i class="far fa-user"></i>
                            <?php $dyat->posted_by(); ?>
                        </li>
                    <?php endif; ?>
                    <li>
                        <i class="far fa-folder-open"></i>
                        <?php the_category(', ', '') ?>
                    </li>
                </ul>
            <?php endif;
            the_content();
            $dyat->link_pages();
            ?>
        </div>
        <?php if ('post' == get_post_type() && ((has_tag() && $post_single_meta['posted_tag']) || (shortcode_exists('dyat_post_share') && $post_single_meta['posted_share']))): ?>
            <div class="blog-details-footer">
                <?php if (has_tag() && $post_single_meta['posted_tag']): ?>
                    <div class="left">
                        <h5 class="title"><?php echo esc_html__('Tags:', 'dyat') ?></h5>
                        <?php $dyat->posted_tag(); ?>
                    </div>
                <?php endif; ?>
                <?php if (shortcode_exists('dyat_post_share') && $post_single_meta['posted_share']) : ?>
                    <div class="right">
                        <h5 class="title"><?php echo esc_html__('Social Share:', 'dyat') ?></h5>
                        <?php
                        if (shortcode_exists('dyat_post_share') && $post_single_meta['posted_share']) {
                            echo do_shortcode('[dyat_post_share]');
                        }
                        ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif;
        if ($post_single_meta['next_post_nav_btn'] && $dyat->is_dyat_core_active()) {
            echo wp_kses($dyat->post_navigation(), $dyat->kses_allowed_html('all'));
        }
        if ($dyat->is_dyat_core_active()) {
            if ($post_single_meta['get_related_post']) {
                $dyat->get_related_post([
                    'post_type' => 'post',
                    'taxonomy' => 'category',
                    'exclude_id' => get_the_ID(),
                    'posts_per_page' => 2
                ]);
            }
        }
        ?>
    </div>

</article><!-- #post-<?php the_ID(); ?> -->
