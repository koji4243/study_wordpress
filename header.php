<?php
/**
 * Header template.
 */
?><!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
	<div class="site-header__inner">
		<p class="site-branding">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php echo esc_html( get_theme_mod( 'company_name', '株式会社〇〇〇コーポレーション' ) ); ?>
			</a>
		</p>

		<button type="button" class="nav-toggle" aria-expanded="false" aria-controls="primary-menu">
			<span class="nav-toggle__bar"></span>
			<span class="nav-toggle__bar"></span>
			<span class="nav-toggle__bar"></span>
			<span class="screen-reader-text">メニュー</span>
		</button>

		<nav class="site-nav" aria-label="メインナビゲーション">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_id'        => 'primary-menu',
					'menu_class'     => 'nav-menu',
					'fallback_cb'    => 'project_nav_fallback',
				)
			);
			?>
		</nav>
	</div>
</header>
