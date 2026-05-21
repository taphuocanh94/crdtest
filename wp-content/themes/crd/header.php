<?php
$language = get_locale();
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<?php if (is_front_page()): ?>
		<?php

		$site_logo = get_field('site_global_logo', 'option');

		?>
		<meta property="og:title" content="<?php echo esc_html(pll__('CRD Viet Nam')); ?>">
		<meta property="og:image" content="<?php echo esc_url($site_logo[$language]); ?>">
		<meta property="og:description" content="<?php echo esc_html(pll__('Trung tâm Phát triển Nông thôn miền Trung Việt Nam')); ?>">
		<meta property="og:url" content="https://example.com/page.html">
	<?php endif; ?>
	<?php wp_head(); ?>
</head>

<?php
$navbar_scheme   = get_theme_mod('navbar_scheme', 'navbar-dark'); // Get custom meta-value.
$navbar_position = get_theme_mod('navbar_position', 'static'); // Get custom meta-value.

$search_enabled  = get_theme_mod('search_enabled', '1'); // Get custom meta-value.
?>

<body <?php body_class(); ?>>

	<?php wp_body_open(); ?>

	<a href="#main" class="visually-hidden-focusable"><?php esc_html_e('Skip to main content', 'crd'); ?></a>

	<div id="wrapper">
		<header>
			<div class="container">
				<div class="logo-banner">
					
				<a class="navbar-brand" href="<?php echo esc_url(home_url()); ?>" title="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" rel="home">
					<?php
					$language = get_locale();

					$site_logo = get_field('site_global_logo', 'option');
					$header_logo = get_theme_mod('header_logo'); // Get custom meta-value.
					$header_logo = $site_logo[$language];
					if (! empty($header_logo)) :
					?>
						<img src="<?php echo $header_logo; ?>" alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" />
						<!-- <img src="<?php echo esc_url($header_logo); ?>" alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" /> -->
					<?php
					else :
						echo '<h1>' . esc_attr(get_bloginfo('name', 'display')) . '</h1>';
					endif;
					?>
				</a>
				<?php
				$header_banner = get_field('header_banner', 'option');
				$header_banner = $header_banner[$language];
				if (! empty($header_banner)) :
				?>
					<div class="banner">
						<img src="<?php echo $header_banner; ?>" alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" />
					</div>
				<?php
				endif;
				?>

				</div>
			</div>
				<nav id="header" class="navbar navbar-expand-lg <?php echo esc_attr($navbar_scheme);
																if (isset($navbar_position) && 'fixed_top' === $navbar_position) : echo ' fixed-top';
																elseif (isset($navbar_position) && 'fixed_bottom' === $navbar_position) : echo ' fixed-bottom';
																endif;
																if (is_home() || is_front_page()) : echo ' home';
																endif; ?>">



			<div class="container">
					<button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar" aria-controls="navbar" aria-expanded="false" aria-label="<?php esc_attr_e('Toggle navigation', 'crd'); ?>">
						<span class="navbar-toggler-icon"></span>
					</button>
					<ul class="crd-lang-switcher mobile">
						<?php pll_the_languages(array('show_flags' => 1, 'show_names' => 0)); ?>
					</ul>

					<div id="navbar" class="collapse navbar-collapse">
						<?php
						// Loading WordPress Custom Menu (theme_location).
						wp_nav_menu(
							array(
								'menu_class'     => 'navbar-nav me-auto',
								'container'      => '',
								'fallback_cb'    => 'WP_Bootstrap_Navwalker::fallback',
								'walker'         => new WP_Bootstrap_Navwalker(),
								'theme_location' => 'main-menu',
							)
						);
						?>
						<ul class="crd-lang-switcher">
							<?php pll_the_languages(array('show_flags' => 1, 'show_names' => 0)); ?>
						</ul>
						<?php
						if ('1' === $search_enabled) :
						?>
							<div class="navbar-search-wrapper">
								<button class="navbar-search-toggle-button" id="toggle-header-search-form-btn"><i class="bi bi-search"></i></button>
								<form id="header-search-form" class="search-form my-lg-0 d-block d-lg-none" role="search" method="get" action="<?php echo esc_url(get_site_url()); ?>">
									<div class="input-group">
										<input type="text" name="s" class="form-control" placeholder="<?php esc_attr_e('Search', 'crd'); ?>" title="<?php esc_attr_e('Search', 'crd'); ?>" />
										<button type="submit" name="submit" class="btn btn-outline-secondary"><i class="bi bi-search"></i></button>
									</div>
								</form>
							</div>
						<?php
						endif;
						?>
					</div><!-- /.navbar-collapse -->
			</div><!-- /.container -->
				</nav><!-- /#header -->
		</header>

		<main id="main" <?php if (!is_front_page() && false) {
							echo 'class="container"';
						} ?> <?php if (isset($navbar_position) && 'fixed_top' === $navbar_position) : echo ' style="padding-top: 100px;"';
								elseif (isset($navbar_position) && 'fixed_bottom' === $navbar_position) : echo ' style="padding-bottom: 100px;"';
								endif; ?>>

			<?php

			if (is_tax('wpdmcategory')):
				$title_bg_url = 'https://c1.wallpaperflare.com/preview/129/169/312/books-bookshelf-library-education.jpg';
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
						echo apply_filters('category_archive_meta', '<div class="category-archive-meta">' . $category_description . '</div>');
					endif;
					?>
				</div>
			<?php endif; ?>