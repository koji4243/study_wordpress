<?php
/**
 * Single template for the "car" custom post type.
 */

get_header();

while ( have_posts() ) :
	the_post();

	$meta       = project_get_car_meta( get_the_ID() );
	$image_ids  = project_get_car_images( get_the_ID() );
	$phone      = get_theme_mod( 'company_phone', '000-0000-0000' );
	$phone_href = preg_replace( '/[^0-9]/', '', $phone );
	?>
	<article <?php post_class( 'single-car' ); ?>>
		<section class="section">
			<div class="container">
				<p class="back-link"><a href="<?php echo esc_url( get_post_type_archive_link( 'car' ) ); ?>">&laquo; 中古車一覧に戻る</a></p>

				<div class="car-detail">
					<div class="car-detail__gallery">
						<?php if ( ! empty( $image_ids ) ) : ?>
							<div class="car-detail__main">
								<img id="car-main-image" src="<?php echo esc_url( wp_get_attachment_image_url( $image_ids[0], 'car-large' ) ); ?>" alt="<?php the_title_attribute(); ?>">
							</div>
							<?php if ( count( $image_ids ) > 1 ) : ?>
								<div class="car-detail__thumbs">
									<?php foreach ( $image_ids as $index => $image_id ) : ?>
										<img
											class="car-thumb <?php echo 0 === $index ? 'is-active' : ''; ?>"
											src="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'thumbnail' ) ); ?>"
											data-full="<?php echo esc_url( wp_get_attachment_image_url( $image_id, 'car-large' ) ); ?>"
											alt="<?php the_title_attribute(); ?> 画像<?php echo esc_attr( $index + 1 ); ?>">
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						<?php else : ?>
							<div class="car-detail__main car-detail__main--noimage">No Image</div>
						<?php endif; ?>
					</div>

					<div class="car-detail__info">
						<time class="car-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?>掲載</time>
						<h1 class="car-detail__title"><?php the_title(); ?></h1>
						<p class="car-detail__price"><?php echo esc_html( project_format_price( $meta['price'] ) ); ?></p>

						<dl class="info-list">
							<?php if ( $meta['maker'] ) : ?>
								<div class="info-list__row"><dt>メーカー</dt><dd><?php echo esc_html( $meta['maker'] ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $meta['model'] ) : ?>
								<div class="info-list__row"><dt>型式</dt><dd><?php echo esc_html( $meta['model'] ); ?></dd></div>
							<?php endif; ?>
							<?php if ( $meta['company'] ) : ?>
								<div class="info-list__row"><dt>取扱店舗</dt><dd><?php echo esc_html( $meta['company'] ); ?></dd></div>
							<?php endif; ?>
						</dl>

						<div class="contact-box contact-box--compact">
							<p class="contact-box__label">在庫確認・お問い合わせ</p>
							<a href="tel:<?php echo esc_attr( $phone_href ); ?>" class="contact-box__phone">
								<img src="<?php echo esc_url( get_template_directory_uri() . '/image/tell.png' ); ?>" alt="" class="contact-box__phone-icon">
								<span><?php echo esc_html( $phone ); ?></span>
							</a>
							<?php if ( get_theme_mod( 'business_hours', '' ) ) : ?>
								<p class="contact-box__hours"><?php echo esc_html( get_theme_mod( 'business_hours', '' ) ); ?></p>
							<?php endif; ?>
						</div>
					</div>
				</div>

				<?php if ( $meta['description'] ) : ?>
					<div class="entry-content car-detail__description">
						<h2 class="section__subtitle">車両説明</h2>
						<?php echo wp_kses_post( $meta['description'] ); ?>
					</div>
				<?php endif; ?>
			</div>
		</section>
	</article>
	<?php
endwhile;

get_footer();
