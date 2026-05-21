<?php
$language = get_locale();
?>
</main><!-- /#main -->
<footer id="footer" style="--background-image-item: url(<?php echo get_template_directory_uri() . '/imgs/footer-bg-item.png'; ?>);">
	<div class="container">
		<div class="site-infos">
			<div class="site-infos-col-1">
				<!-- logo -->
				<a href="<?php echo esc_url(get_home_url()); ?>">
					<?php $site_logo = get_field('site_global_logo', 'option'); ?>
					<img height=70 src="<?php echo esc_url($site_logo[$language]); ?>"" alt="">
				</a>
				<!-- blogdescription -->
				<p><b><?php echo esc_html(pll__('Trung tâm Phát triển Nông thôn miền Trung Việt Nam')); ?></b></p>
				<!-- Address -->
				<?php $address = get_field('site_global_address', 'option'); ?>
				<p><?php echo esc_html(pll__('Địa chỉ:')); ?> <b><?php echo esc_html($address[$language]); ?></b></p>
				<!-- Phone -->
				<?php $phone = get_field('site_global_phone_number', 'option'); ?>
				<p><?php echo esc_html(pll__('Số điện thoại:')); ?>  <b><?php echo esc_html($phone); ?></b></p>
				<!-- Email -->
				<?php $email = get_field('site_global_email', 'option'); ?>
				<p><?php echo esc_html(pll__('Email:')); ?>  <b><?php echo esc_html($email); ?></b></p>
				<!-- Website -->
				<p><?php echo esc_html(pll__('Website:')); ?>  <b>https://crdvietnam.org</b></p>


			</div>
			<div class=" site-infos-col-2">
					<?php
					if (has_nav_menu('footer-menu-01')) :
						wp_nav_menu(
							array(
								// 'container'       => 'nav',
								// 'container_class' => 'col-md-6',
								'theme_location'  => 'footer-menu-01',
								'items_wrap'      => '<ul class="menu">%3$s</ul>',
							)
						);
					endif;
					?>
			</div>
			<div class="site-infos-col-3">
				<?php
				if (has_nav_menu('footer-menu-02')) :
					wp_nav_menu(
						array(
							// 'container'       => 'nav',
							// 'container_class' => 'col-md-6',
							'theme_location'  => 'footer-menu-02',
							'items_wrap'      => '<ul class="menu">%3$s</ul>',
						)
					);
				endif;
				?>
			</div>
			<div class="site-infos-col-4">
				<?php
				if (has_nav_menu('footer-menu-03')) :
					wp_nav_menu(
						array(
							// 'container'       => 'nav',
							// 'container_class' => 'col-md-6',
							'theme_location'  => 'footer-menu-03',
							'items_wrap'      => '<ul class="menu">%3$s</ul>',
						)
					);
				endif;
				?>

				<?php if ($page_lien_he = get_page_by_path('lien-he', OBJECT, 'page'))
					$page_lien_he_id = $page_lien_he->ID;
				else
					$page_lien_he_id = 0;
				?>
			</div>
			<div class="site-infos-col-5">
				<?php
				$page_lien_he_translated = pll_get_post($page_lien_he_id);
				?>
				<a class="contact-button" href="<?php echo esc_url(get_permalink($page_lien_he_translated)); ?>">
					<i class="bi bi-envelope-fill"></i>
					<?php echo pll__('Hòm thư góp ý'); ?>
				</a>
				<?php

				_site_socials(array(

					'wrap_before' => '<div class="footer-social-links">',

					'wrap_after'  => '</div>',

					'item_before' => '',

					'item_after'  => '',

				));
				?>
			</div>
		</div><!-- /.row -->
	</div><!-- /.container -->
</footer><!-- /#footer -->
<div class="copyright">
	<div class="container">
		<p><?php printf(esc_html__('&copy; %1$s %2$s. All rights reserved.', 'crd'), wp_date('Y'), get_bloginfo('name', 'display')); ?></p>
	</div>
</div>
</div><!-- /#wrapper -->
<?php
wp_footer();
?>
</body>

</html>