<?php

/**
 * The Template for displaying Tag Archive pages.
 */
get_header();

$title_bg_url = 'https://placehold.co/1920x380/EEE/31343C';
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
	<h1 class="page-title"><?php printf(esc_html__('%s', 'crd'), single_tag_title('', false)); ?></h1>
	<?php
	$tag_description = tag_description();
	if (! empty($tag_description)) :
		echo apply_filters('tag_archive_meta', '<div class="tag-archive-meta entry-description">' . $tag_description . '</div>');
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
