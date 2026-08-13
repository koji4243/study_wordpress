<?php
/**
 * Fallback template.
 */

get_header();
?>

<section class="section">
	<div class="container container--narrow">
		<?php if ( have_posts() ) : ?>
			<div class="card-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<a href="<?php the_permalink(); ?>" class="news-card">
						<time class="news-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
						<h2 class="news-card__title"><?php the_title(); ?></h2>
					</a>
					<?php
				endwhile;
				?>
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
		<?php else : ?>
			<p class="empty-message">コンテンツが見つかりませんでした。</p>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
