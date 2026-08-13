<?php
/**
 * Archive template for the "news" custom post type.
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1 class="page-hero__title">News</h1>
		<p class="page-hero__lead">お知らせ一覧</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="card-grid">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<a href="<?php the_permalink(); ?>" class="news-card">
						<span class="news-card__tag"><?php echo esc_html( project_news_type_label( get_the_ID() ) ); ?></span>
						<time class="news-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
						<h2 class="news-card__title"><?php the_title(); ?></h2>
					</a>
					<?php
				endwhile;
				?>
			<?php else : ?>
				<p class="empty-message">お知らせはまだありません。</p>
			<?php endif; ?>
		</div>

		<div class="pagination">
			<?php
			echo paginate_links(
				array(
					'prev_text' => '&laquo; 前へ',
					'next_text' => '次へ &raquo;',
				)
			);
			?>
		</div>
	</div>
</section>

<?php
get_footer();
