<?php

/**
 * The template for displaying the archive loop.
 */

if (have_posts()) :
?>
	<div class="container">
		<div class="posts-archive posts-list">
			<?php
			while (have_posts()) :
				the_post();

				/**
				 * Include the Post-Format-specific template for the content.
				 * If you want to overload this in a child theme then include a file
				 * called content-___.php (where ___ is the Post Format name) and that will be used instead.
				 */
				// get_template_part( 'content', 'index' ); // Post format: content-index.php
			?>
				<div class="">
					<div class="post-thumbnail">
					    <a class="post-thumbnail-link" href="<?php the_permalink() ?>" rel="bookmark" title="<?php the_title(); ?>">
					<?php
					if (has_post_thumbnail()) {
						echo get_the_post_thumbnail(get_the_ID(), 'post-list-item-thumbnail');
					} else if (has_post_format('video')) {
						$youtube_video_id = get_field('youtube_video_id');
						if ($youtube_video_id) {
							$title_bg_url = 'https://img.youtube.com/vi/'.$youtube_video_id.'/hq720.jpg';
							echo '<img src="'.$title_bg_url.'"/>';
						} else {
							echo '<img src="https://placehold.co/420x280/EEE/31343C"/>';
						}
					} else {
						echo '<img src="https://placehold.co/420x280/EEE/31343C"/>';
					}
					?>
					</a>
					<span class="post-date"><?php echo get_the_date('d/m/Y'); ?></span>
					<?php
					if (has_post_format('gallery')):
						$images = get_field('gallery');
						if ($images):
					?>
						<div class="post-count-items"><?php echo esc_html(count($images)); ?> <i class="bi bi-card-image"></i></div>
					<?php endif; endif; ?>
					</div>
					<a class="post-title" href="<?php the_permalink() ?>" rel="bookmark" title="<?php the_title(); ?>"><?php the_title(); ?></a>
					<?php the_excerpt(); ?>
				</div>
			<?php
			endwhile;
			?>
		</div>
	</div>
<?php
endif;

wp_reset_postdata();

if (is_category()) {
	$category = get_category( get_query_var( 'cat' ) );

	//Protect against arbitrary paged values
	$paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;

	$args = array(
		'posts_per_page' => 12,
		'category_name' => $category->slug,
		'paged' => $paged,
	);
} else if ( is_tag() ) {
	$tag = get_tag( get_query_var( 'tag' ) );
	
	//Protect against arbitrary paged values
	$paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;

	$args = array(
		'posts_per_page' => 12,
		'tag_name' => get_query_var( 'tag' ),
		'paged' => $paged,
		'tax_query' => array(
			array (
				'taxonomy' => 'post_tag',
				'field' => 'slug',
				'terms' => get_query_var( 'tag' ),
			)
		),
	);
} else {
	$term = get_term_by( 'slug', get_query_var('term'), get_query_var('taxonomy') );

	//Protect against arbitrary paged values
	$paged = ( get_query_var( 'paged' ) ) ? absint( get_query_var( 'paged' ) ) : 1;

	$args = array(
		'posts_per_page' => 12,
		'tag_name' => $term->slug,
		'paged' => $paged,
		'tax_query' => array(
			array (
				'taxonomy' => get_query_var('taxonomy'),
				'field' => 'slug',
				'terms' => $term->slug,
			)
		),
	);
}

$the_query = new WP_Query( $args );

$big = 999999999; // need an unlikely integer
echo '<div class="pagination">';
echo paginate_links( array(
	'base' => str_replace( $big, '%#%', esc_url( get_pagenum_link( $big ) ) ),
	'format' => '?paged=%#%',
	'current' => max( 1, get_query_var('paged') ),
	'total' => $the_query->max_num_pages,
	'prev_next' => false
) );
echo '</div>';
