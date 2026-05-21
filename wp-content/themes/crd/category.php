<?php

/**
 * The Template for displaying Category Archive pages.
 */
get_header();

$title_bg_url = get_template_directory_uri() . '/imgs/13.jpg'; //'https://placehold.co/1920x380/EEE/31343C';
// vars
$queried_object = get_queried_object(); 
$taxonomy = $queried_object->taxonomy;
$term_id = $queried_object->term_id;  
$title_background = get_field('title_background', $taxonomy . '_' . $term_id);
if ($title_background) {
	$title_bg_url = $title_background;
}
?>
<div class="page-header" style="--bg-url: url('<?php echo $title_bg_url; ?>')">
	<h1 class="page-title"><?php printf(esc_html__('%s', 'crd'), single_cat_title('', false)); ?></h1>
	<?php
	$category_description = category_description();
	if (! empty($category_description)) :
		echo apply_filters('category_archive_meta', '<div class="category-archive-meta entry-description">' . $category_description . '</div>');
	endif;
	?>
</div>
<?php
if (have_posts()) :
?>

<?php
	get_template_part('archive', 'loop');
else :
	// 404.
	get_template_part('content', 'none');
endif;

wp_reset_postdata(); // End of the loop.

get_footer();
