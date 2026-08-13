<?php
/**
 * Archive template for the "car" custom post type.
 */

get_header();
?>

<section class="page-hero">
	<div class="container">
		<h1 class="page-hero__title">中古車一覧</h1>
		<p class="page-hero__lead">在庫車両からお選びください</p>
	</div>
</section>

<section class="section">
	<div class="container">
		<div class="card-grid">
			<?php if ( have_posts() ) : ?>
				<?php
				while ( have_posts() ) :
					the_post();
					$meta          = project_get_car_meta( get_the_ID() );
					$main_image_id = project_get_car_main_image_id( get_the_ID() );
					?>
					<a href="<?php the_permalink(); ?>" class="car-card">
						<div class="car-card__image">
							<?php if ( $main_image_id ) : ?>
								<?php echo wp_get_attachment_image( $main_image_id, 'car-thumb' ); ?>
							<?php else : ?>
								<div class="car-card__noimage">No Image</div>
							<?php endif; ?>
							<span class="car-card__price"><?php echo esc_html( project_format_price( $meta['price'] ) ); ?></span>
						</div>
						<div class="car-card__body">
							<time class="car-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
							<h2 class="car-card__title"><?php the_title(); ?></h2>
							<ul class="car-card__specs">
								<?php if ( $meta['maker'] ) : ?><li><?php echo esc_html( $meta['maker'] ); ?></li><?php endif; ?>
								<?php if ( $meta['model'] ) : ?><li><?php echo esc_html( $meta['model'] ); ?></li><?php endif; ?>
								<?php if ( $meta['company'] ) : ?><li><?php echo esc_html( $meta['company'] ); ?></li><?php endif; ?>
							</ul>
						</div>
					</a>
					<?php
				endwhile;
				?>
			<?php else : ?>
				<p class="empty-message">現在掲載中の車両はありません。</p>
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
