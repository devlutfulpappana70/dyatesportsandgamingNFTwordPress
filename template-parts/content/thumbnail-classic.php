<?php
/**
 * Post Thumbnail Functions
 * @package dyat
 * @since 1.0.0
 */

$dyat = dyat();
if (has_post_thumbnail()): ?>
    <div class="thumbnail">
        <?php $dyat->post_thumbnail('post-thumbnail'); ?>
    </div>
<?php endif; ?>