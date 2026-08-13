<?php
/**
 * Single template for the "news" custom post type.
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'single-news' ); ?>>
		<section class="page-hero">
			<div class="container container--narrow">
				<span class="news-card__tag"><?php echo esc_html( project_news_type_label( get_the_ID() ) ); ?></span>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
				<time class="page-hero__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
			</div>
		</section>

		<section class="section">
			<div class="container container--narrow">
				<?php if ( has_post_thumbnail() ) : ?>
					<div class="single-news__thumb"><?php the_post_thumbnail( 'large' ); ?></div>
				<?php endif; ?>

				<?php $news_content = project_get_news_content( get_the_ID() ); ?>
				<?php if ( $news_content ) : ?>
					<div class="entry-content">
						<?php echo wp_kses_post( $news_content ); ?>
					</div>
				<?php endif; ?>

				<p class="back-link"><a href="<?php echo esc_url( get_post_type_archive_link( 'news' ) ); ?>">&laquo; お知らせ一覧に戻る</a></p>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_footer();
