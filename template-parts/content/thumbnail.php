<?php
/**
 * Post Thumbnail 
 * @package dyat
 * @since 1.0.0
 */
?>

 <div class="thumbnail">
    <?php
    if (has_post_thumbnail() && get_post_type() == 'post') {
        dyat()->post_thumbnail('post-thumbnail');
    }
    ?>
</div>
