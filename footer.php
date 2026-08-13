<?php
/**
 * Footer template.
 */
?>
	<footer class="site-footer">
		<div class="site-footer__inner">
			<div class="site-footer__col">
				<p class="site-footer__brand"><?php echo esc_html( get_theme_mod( 'company_name', '株式会社〇〇〇コーポレーション' ) ); ?></p>
				<p><?php echo esc_html( get_theme_mod( 'company_postal', '' ) ); ?> <?php echo esc_html( get_theme_mod( 'company_address', '' ) ); ?></p>
				<p class="site-footer__phone">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/image/tell.png' ); ?>" alt="" class="site-footer__phone-icon">
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9]/', '', get_theme_mod( 'company_phone', '' ) ) ); ?>"><?php echo esc_html( get_theme_mod( 'company_phone', '' ) ); ?></a>
				</p>
			</div>

			<nav class="site-footer__col" aria-label="フッターナビゲーション">
				<ul class="footer-menu">
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'news' ) ); ?>">News</a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'car' ) ); ?>">中古車一覧</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#company' ) ); ?>">会社概要</a></li>
					<li><a href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">お問い合わせ</a></li>
				</ul>
			</nav>
		</div>

		<p class="site-footer__copyright">&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( get_theme_mod( 'company_name', '株式会社〇〇〇コーポレーション' ) ); ?></p>
	</footer>

<?php wp_footer(); ?>
</body>
</html>
