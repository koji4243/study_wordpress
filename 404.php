<?php
/**
 * 404 template.
 */

get_header();
?>

<section class="section section--404">
	<div class="container container--narrow">
		<h1 class="page-hero__title">ページが見つかりませんでした</h1>
		<p>お探しのページは移動または削除された可能性があります。</p>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--accent">トップページに戻る</a></p>
	</div>
</section>

<?php
get_footer();
