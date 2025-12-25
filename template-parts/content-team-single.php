<?php
/**
 * Template part for displaying single team post
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package dyat
 */

$dyat = dyat();
$dyat_meta = get_post_meta(get_the_ID(), 'dyat_team_options', true);
$img_id = get_post_thumbnail_id(get_the_ID()) ? get_post_thumbnail_id(get_the_ID()) : false;
$img_url_val = $img_id ? wp_get_attachment_image_src($img_id, 'full', false) : '';
$img_url = is_array($img_url_val) && !empty($img_url_val) ? $img_url_val[0] : '';
$img_alt = $img_id ? get_post_meta($img_id, '_wp_attachment_image_alt', true) : '';
$designation = isset($dyat_meta['designation']) && !empty($dyat_meta['designation']) ? $dyat_meta['designation'] : '';
$description = isset($dyat_meta['description']) && !empty($dyat_meta['description']) ? $dyat_meta['description'] : '';
$description_2 = isset($dyat_meta['description_2']) && !empty($dyat_meta['description_2']) ? $dyat_meta['description_2'] : '';
$team_info = isset($dyat_meta['team-info']) && !empty($dyat_meta['team-info']) ? $dyat_meta['team-info'] : '';

?>

<article id="post-<?php the_ID(); ?>" <?php post_class('dyat-details-content-area team-details-section'); ?>>
    <div class="entry-content">
        <?php
        the_content();
        $dyat->link_pages();
        ?>
    </div>
</article><!-- #post-<?php the_ID(); ?> -->