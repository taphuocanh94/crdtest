<?php

/**
 * The template for displaying content in the single.php template.
 */

$title_bg_url = 'https://placehold.co/1296x320/EEE/31343C';
$youtube_video_id = get_field('youtube_video_id');
if ($youtube_video_id) {
    $title_bg_url = 'https://img.youtube.com/vi/'.$youtube_video_id.'/hq720.jpg';
}
if (has_post_thumbnail()) {
    $title_bg_url = get_the_post_thumbnail_url(get_the_ID(), 'header-title-banner');
}

?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
    <div class="entry-header" style="--bg-url: url('<?php echo $title_bg_url; ?>')">
        <h1 class="entry-title"><?php the_title(); ?></h1>
        <?php
        if ('post' === get_post_type()) {
        ?>
            <div class="entry-meta">
                <?php crd_article_posted_on(); ?>
            </div><!-- /.entry-meta -->
        <?php
        }
        ?>
    </div><!-- /.entry-header -->
    <div class="entry-content">
        <?php

        the_content();

        if ($youtube_video_id): ?>
            <iframe class="embed-youtube" src="https://www.youtube.com/embed/<?php echo $youtube_video_id; ?>" title="<?php the_title(); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        <?php endif; ?>
    </div><!-- /.entry-content -->



    <footer class="entry-meta">
        <div class="post-taxonomies">
            <?php
            /* translators: used between list items, there is a space after the comma */
            $category_list = get_the_category_list(__(', ', 'crd'));

            /* translators: used between list items, there is a space after the comma */
            $tag_list = get_the_tag_list('', __(', ', 'crd'));


            if ('' != $category_list) {
                if (count(explode(', ', $category_list)) > 1) {
                    echo __('Categories: ', 'crd') . $category_list;
                } else {
                    echo __('Category: ', 'crd') . $category_list;
                }
            }
            if ('' != $tag_list) {
                if (count(explode(', ', $tag_list)) > 1) {
                    echo __('Tags: ', 'crd') . $tag_list;
                } else {
                    echo __('Tag: ', 'crd') . $tag_list;
                }
            }
            ?>
        </div>
        <?php
        edit_post_link(__('Edit', 'crd'), '<span class="edit-link">', '</span>');
        ?>
    </footer><!-- /.entry-meta -->
    <hr style="max-width:800px; margin-left:auto; margin-right:auto; padding-right: calc(var(--bs-gutter-x) * .5); padding-left: calc(var(--bs-gutter-x) * .5);">
</article><!-- /#post-<?php the_ID(); ?> -->