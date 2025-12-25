<?php
/**
 * Post Meta Functions
 * @package dyat
 * @since 1.0.0
 */

$dyat = dyat();
$post_meta = Dyat_Group_Fields_Value::post_meta('blog_post');
?>
<div class="post-meta-wrap">
    <ul class="post-meta">
        <?php if ($post_meta['posted_by']): ?>
            <li>
                <i class="far fa-user"></i>
                <?php $dyat->posted_by(); ?>
            </li>
        <?php endif; ?>
        <li>
            <i class="far fa-folder-open"></i>
            <?php $dyat->posted_on(); ?>
        </li>
        <li>
            <i class="far fa-comments"></i>
            <?php $dyat->comment_count(); ?>
        </li>
    </ul>
</div>