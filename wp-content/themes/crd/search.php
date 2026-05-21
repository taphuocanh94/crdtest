<?php
/**
 * The Template for displaying Search Results pages.
 */

get_header();
$title_bg_url = get_template_directory_uri().'/imgs/search.jpg';
if ( have_posts() ) :
?>	
	<header class="page-header" style="--bg-url: url('<?php echo $title_bg_url; ?>')">
		<h1 class="page-title"><?php printf( esc_html__( 'Search Results for: %s', 'crd' ), get_search_query() ); ?></h1>
	</header>
<?php
	get_template_part( 'archive', 'loop' );
else :
?>
	<article id="post-0" class="post no-results not-found">
		<header class="entry-header">
			<h1 class="entry-title"><?php esc_html_e( 'Nothing Found', 'crd' ); ?></h1>
		</header><!-- /.entry-header -->
		<p><?php esc_html_e( 'Sorry, but nothing matched your search criteria. Please try again with some different keywords.', 'crd' ); ?></p>
		<?php
			get_search_form();
		?>
	</article><!-- /#post-0 -->
<?php
endif;
wp_reset_postdata();

get_footer();
