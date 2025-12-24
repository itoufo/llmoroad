<header id="site-header" class="<?php road_the_class_name( 'site-header' ); ?>" role="banner" itemscope itemtype="https://schema.org/WPHeader">
	<?php do_action( 'road_site_header_prepend' ); ?>
	<div id="site-header-container" class="<?php road_the_class_name( 'site-header-container' ); ?> container">

		<?php
		if ( is_front_page() ) {
			$title_tag = 'h1';
		} else {
			$title_tag = 'div';
		}
		?>
		<<?php echo $title_tag; ?> class="<?php road_the_class_name( 'site-header-logo' ); ?>">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<span><?php road_print_headlogo(); ?></span>
		</a>
		</<?php echo $title_tag; ?>>

		<?php do_action( 'road_site_header_logo_after' ); ?>

		<?php
		if ( class_exists( 'VK_Description_Walker' ) ) {
			wp_nav_menu(
				array(
					'theme_location'  => 'global-nav',
					'container'       => 'nav',
					'container_class' => road_get_the_class_name( 'global-nav' ),
					'container_id'    => 'global-nav',
					'container_aria_label' => __( 'Main Navigation', 'road_cms' ),
					'items_wrap'      => '<ul id="%1$s" class="%2$s vk-menu-acc global-nav-list nav">%3$s</ul>',
					'fallback_cb'     => '',
					'echo'            => true,
					'walker'          => new VK_Description_Walker(),
				)
			);
		}
		?>
	</div>
	<?php do_action( 'road_site_header_append' ); ?>
</header>
