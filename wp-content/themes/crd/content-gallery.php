<?php

/**
 * The template for displaying content in the single.php template.
 */

$title_bg_url = 'https://placehold.co/1296x320/EEE/31343C';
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
        $images = get_field('gallery');
        $size = 'full'; // (thumbnail, medium, large, full or custom size)
        if ($images): ?>
            <div id="carouselExampleIndicators" class="carousel slide carousel-fade carousel-thumbs-top" data-bs-ride="carousel">
                <!-- Thumbnails -->
                <div class="slider carousel-indicators position-absolute">
                    <?php foreach ($images as $key => $image_id): ?>
                        <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="<?php echo $key; ?>" <?php echo (!$key) ? ' class="active" aria-current="true"' : ''; ?> aria-label="Slide <?php echo $key; ?>">
                            <img class="d-block w-100"
                                src="<?php echo wp_get_attachment_image_url($image_id, 'thumbnail'); ?>" class="img-fluid" />
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Slides -->
                <div class="carousel-inner mb-5">
                    <?php foreach ($images as $key => $image_id): ?>
                        <div class="carousel-item<?php echo (!$key) ? ' active' : ''; ?>">
                            <img src="<?php echo wp_get_attachment_image_url($image_id, $size); ?>" class="d-block w-100" alt="..." />
                        </div>
                    <?php endforeach; ?>
                </div>
                <!-- Controls -->
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>

                <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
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