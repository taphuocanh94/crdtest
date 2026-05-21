<?php

/**
 * The Template for displaying all single posts.
 */

get_header();

if (have_posts()) :
	while (have_posts()) :
		the_post();
		if (has_post_format('video')) {
			get_template_part('content', 'video');
		} else if (has_post_format('gallery')) {
			get_template_part('content', 'gallery');
		} else {
			get_template_part('content', 'single');
		}


	// If comments are open or we have at least one comment, load up the comment template.
	// if (comments_open() || get_comments_number()) :
	// 	comments_template();
	// endif;
	endwhile;
endif;

wp_reset_postdata();

$count_posts = wp_count_posts();

if ($count_posts->publish > '1') :
	$next_post = get_next_post();
	$prev_post = get_previous_post();
?>
	<div class="container">
		<div class="posts-related-wrapper">
			<h3>
				<?php pll_e('Bài viết liên quan'); ?>
			</h3>
			<div class="posts-related posts-list">
				<?php

				$related = get_posts(array('category__in' => wp_get_post_categories(get_the_ID()), 'numberposts' => 6, 'post__not_in' => array(get_the_ID())));
				if ($related) foreach ($related as $post) {
					setup_postdata($post); ?>
					<div class="g-col-4">
						<?php
						if (has_post_thumbnail()) {
							echo '<div class="post-thumbnail"><a class="post-title" href="' . get_the_permalink() . '" rel="bookmark" title="' . get_the_title() . '">' . get_the_post_thumbnail(get_the_ID(), 'post-list-item-thumbnail') . '</a></div>';
						} else if (has_post_format('video')) {
							$youtube_video_id = get_field('youtube_video_id');
							if ($youtube_video_id) {
								$title_bg_url = 'https://img.youtube.com/vi/' . $youtube_video_id . '/hq720.jpg';
								echo '<div class="post-thumbnail"><a class="post-title" href="' . get_the_permalink() . '" rel="bookmark" title="' . get_the_title() . '"><img src="' . $title_bg_url . '"/></a></div>';
							} else {
								echo '<div class="post-thumbnail"><a class="post-title" href="' . get_the_permalink() . '" rel="bookmark" title="' . get_the_title() . '"><img src="https://placehold.co/420x280/EEE/31343C"/></a></div>';
							}
						} else {
							echo '<div class="post-thumbnail"><a class="post-title" href="' . get_the_permalink() . '" rel="bookmark" title="' . get_the_title() . '"><img src="https://placehold.co/420x280/EEE/31343C"/></a></div>';
						}
						?>
						<a class="post-title" href="<?php the_permalink() ?>" rel="bookmark" title="<?php the_title(); ?>"><?php the_title(); ?></a>
						<?php the_excerpt(); ?>
					</div>
				<?php }
				wp_reset_postdata(); ?>
			</div>
		</div><!-- /.posts-related-wrapper -->

	</div>
<?php
endif;

get_footer();
