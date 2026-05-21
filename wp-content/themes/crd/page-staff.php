<?php

/**
 * The Template for displaying all single posts.
 */

get_header();
if (have_posts()) :
    while (have_posts()) :
        the_post();
$title_bg_url = 'https://placehold.co/1296x320/EEE/31343C';
if ( has_post_thumbnail() ) {
						$title_bg_url = get_the_post_thumbnail_url( get_the_ID(), 'header-title-banner' );
					}
?>

<article id="post-<?php the_ID(); ?>" <?php post_class("container"); ?>>
	<div class="entry-header" style="--bg-url: url('<?php echo $title_bg_url; ?>')">
	    <?php if ( is_page() ): ?>
		<h1 class="entry-title" style="text-align: center"><?php the_title(); ?></h1>
	    <?php else: ?>
		<h1 class="entry-title" ><?php the_title(); ?></h1>
	    <?php endif; ?>
		<?php
		if ( 'post' === get_post_type() ) {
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
        if (have_rows('co-founder_members')): ?>
            <!-- header team-1 section -->
            <section class="members co-founder-members-section">
                <div class="members-introduction">
                    <?php the_field('co-founder_introdution'); ?>
                </div>
                <div class="members-list">
                    <?php while (have_rows('co-founder_members')): the_row(); ?>
                        <div class="member-item">
                            <div class="avatar">
                                <?php if ($avatar = get_sub_field('avatar')): ?>
                                    <img src="<?php echo $avatar; ?>" alt="">
                                <?php else: ?>
                                    <img src="/wp-content/themes/crd2019/assets/images/team/team_5.jpg" alt="">
                                <?php endif; ?>
                            </div>
                            <div class="details">
                                <h3 class="name"><?php the_sub_field('title'); ?></h3>
                                <p class="position"><?php the_sub_field('position'); ?></p>
                                <div class="social">
                                    <a href="tel:<?php the_sub_field('phone'); ?>"><i class="bi bi-telephone-fill"></i></a>
                                    <a href="mailto:<?php the_sub_field('email'); ?>"><i class="bi bi-envelope-fill"></i></a>
                                </div>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            
            </section><!-- End team-1 section -->
        <?php endif; ?>

        <section class="members members-teams">
                <div class="section-title">
                    <?php if (false) : ?>
                        <h2>
                            <span class="xs-title">CRD VIỆT NAM</span>
                            CÁN BỘ TRUNG TÂM
                        </h2>
                    <?php else: ?>
                        <h2>
                            <span class="xs-title">CRD VIETNAM</span>
                            Meet with our Team
                        </h2>
                    <?php endif; ?>
                </div>

                <div class="section-content">
                    <?php the_content(); ?>
                </div>

                <?php while (have_rows('members_per_row')): the_row(); ?>
                    <?php
                    if ($group_title = get_sub_field('group_title')) {
                        echo '<h3 class="group-title text-center">' . $group_title . '</h3>';
                    } else {
                        echo '<h3 class="group-title text-center">&nbsp;</h3>';
                    }
                    ?>
                    <div class="members-list">
                        <?php while (have_rows('members')): the_row(); ?>
                            <div class="member-item">
                                    <div class="avatar">
                                        <?php if ($avatar = get_sub_field('avatar')): ?>
                                            <img src="<?php echo $avatar; ?>" alt="">
                                        <?php else: ?>
                                            <img src="/wp-content/themes/crd2019/assets/images/team/team_1.jpg" alt="">
                                        <?php endif; ?>
                                    </div>
                                    <div class="details">
                                        <h3 class="name"><?php the_sub_field('title'); ?></h3>
                                        <p class="position"><?php the_sub_field('position'); ?></p>
                                        <div class="social">
                                            <a href="tel:<?php the_sub_field('phone'); ?>"><i class="bi bi-telephone-fill"></i></a>
                                            <a href="mailto:<?php the_sub_field('email'); ?>"><i class="bi bi-envelope-fill"></i></a>
                                        </div>
                                    </div>
                            </div><!-- .col end -->
                        <?php endwhile; ?>
                    </div><!-- .row end -->
                <?php endwhile; ?>

        </section><!-- End team section -->

        </div><!-- /.entry-content -->

	

	<footer class="entry-meta">
		<div class="post-taxonomies">
		<?php
			/* translators: used between list items, there is a space after the comma */
			$category_list = get_the_category_list( __( ', ', 'crd' ) );

			/* translators: used between list items, there is a space after the comma */
			$tag_list = get_the_tag_list( '', __( ', ', 'crd' ) );

		
		if ( '' != $category_list ) {
			if (count(explode(', ', $category_list)) > 1) {
				echo __( 'Categories: ', 'crd' ) . $category_list;
			} else {
				echo __( 'Category: ', 'crd' ) . $category_list;
			}
		}
		if ( '' != $tag_list ) {
			if (count(explode(', ', $tag_list)) > 1) {
				echo __( 'Tags: ', 'crd' ) . $tag_list;
			} else {
				echo __( 'Tag: ', 'crd' ) . $tag_list;
			}
		}
			?>
		</div>
		<?php
		edit_post_link( __( 'Edit', 'crd' ), '<span class="edit-link">', '</span>' );
	?>
	</footer><!-- /.entry-meta -->
	<hr style="max-width:800px; margin-left:auto; margin-right:auto; padding-right: calc(var(--bs-gutter-x) * .5); padding-left: calc(var(--bs-gutter-x) * .5);">
</article><!-- /#post-<?php the_ID(); ?> -->
    <?php // endif;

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
                <?php _e('Related posts', 'crd'); ?>
            </h3>
            <div class="posts-related posts-list">
                <?php

                $related = get_posts(array('category__in' => wp_get_post_categories(get_the_ID()), 'numberposts' => 6, 'post__not_in' => array(get_the_ID())));
                if ($related) foreach ($related as $post) {
                    setup_postdata($post); ?>
                    <div class="g-col-4">
                        <?php
                        if (has_post_thumbnail()) {
                            echo '<div class="post-thumbnail">' . get_the_post_thumbnail(get_the_ID(), 'post-list-item-thumbnail') . '</div>';
                        } else {
                            echo '<div class="post-thumbnail"><img src="https://placehold.co/420x280/EEE/31343C"/></div>';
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
