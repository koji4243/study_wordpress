<?php
/**
 * Front page: one-page layout — hero, news, cars, company, contact.
 */

get_header();

$phone      = get_theme_mod( 'company_phone', '000-0000-0000' );
$phone_href = preg_replace( '/[^0-9]/', '', $phone );
?>

<section class="hero" id="top" style="background-image:url('<?php echo esc_url( get_template_directory_uri() . '/image/main.jpg' ); ?>');">
	<div class="hero__overlay"></div>
	<div class="hero__content">
		<h1 class="hero__title">安心と信頼の中古車選びを、<br>あなたのそばに。</h1>
		<p class="hero__lead">厳選車両・点検整備済み・充実の保証で、はじめての一台も乗り換えも安心してお任せください。</p>
		<div class="hero__actions">
			<a href="#cars" class="btn btn--accent">中古車を探す</a>
			<a href="#contact" class="btn btn--outline">お問い合わせ</a>
		</div>
	</div>

</section>

<section class="section section--news" id="news">
	<div class="container">
		<h2 class="section__title">News</h2>
		<p class="section__lead">お知らせ・キャンペーン情報</p>

		<ul class="news-list">
			<?php
			$news_query = new WP_Query(
				array(
					'post_type'      => 'news',
					'posts_per_page' => 5,
					'orderby'        => 'date',
					'order'          => 'DESC',
					'no_found_rows'  => true,
				)
			);

			if ( $news_query->have_posts() ) :
				while ( $news_query->have_posts() ) :
					$news_query->the_post();
					?>
					<li class="news-list__item">
						<a href="<?php the_permalink(); ?>">
							<time class="news-list__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date( 'Y.m.d' ) ); ?></time>
							<span class="news-list__tag"><?php echo esc_html( project_news_type_label( get_the_ID() ) ); ?></span>
							<span class="news-list__title"><?php the_title(); ?></span>
						</a>
					</li>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<li class="empty-message">お知らせは準備中です。</li>
				<?php
			endif;
			?>
		</ul>

		<div class="section__more">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'news' ) ); ?>" class="btn btn--outline">ニュース一覧を見る</a>
		</div>
	</div>
</section>

<section class="section section--cars" id="cars">
	<div class="container">
		<h2 class="section__title">中古車一覧</h2>
		<p class="section__lead">厳選した車両をご紹介します</p>

		<div class="card-grid">
			<?php
			$car_query = new WP_Query(
				array(
					'post_type'      => 'car',
					'posts_per_page' => 3,
					'no_found_rows'  => true,
				)
			);

			if ( $car_query->have_posts() ) :
				while ( $car_query->have_posts() ) :
					$car_query->the_post();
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
							<h3 class="car-card__title"><?php the_title(); ?></h3>
							<ul class="car-card__specs">
								<?php if ( $meta['maker'] ) : ?><li><?php echo esc_html( $meta['maker'] ); ?></li><?php endif; ?>
								<?php if ( $meta['model'] ) : ?><li><?php echo esc_html( $meta['model'] ); ?></li><?php endif; ?>
								<?php if ( $meta['company'] ) : ?><li><?php echo esc_html( $meta['company'] ); ?></li><?php endif; ?>
							</ul>
						</div>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
			else :
				?>
				<p class="empty-message">現在掲載中の車両はありません。</p>
				<?php
			endif;
			?>
		</div>

		<div class="section__more">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'car' ) ); ?>" class="btn btn--accent">中古車一覧をすべて見る</a>
		</div>
	</div>
</section>

<section class="section section--company" id="company">
	<div class="container container--narrow">
		<h2 class="section__title">会社概要</h2>

		<dl class="info-list">
			<div class="info-list__row">
				<dt>会社名</dt>
				<dd><?php echo esc_html( get_theme_mod( 'company_name', '株式会社〇〇〇コーポレーション' ) ); ?></dd>
			</div>
			<div class="info-list__row">
				<dt>所在地</dt>
				<dd><?php echo esc_html( get_theme_mod( 'company_postal', '' ) ); ?> <?php echo esc_html( get_theme_mod( 'company_address', '' ) ); ?></dd>
			</div>
			<div class="info-list__row">
				<dt>設立</dt>
				<dd><?php echo esc_html( get_theme_mod( 'company_established', '' ) ); ?></dd>
			</div>
			<div class="info-list__row">
				<dt>代表者</dt>
				<dd><?php echo esc_html( get_theme_mod( 'company_ceo', '' ) ); ?></dd>
			</div>
			<div class="info-list__row">
				<dt>事業内容</dt>
				<dd><?php echo esc_html( get_theme_mod( 'company_business', '' ) ); ?></dd>
			</div>
			<div class="info-list__row">
				<dt>営業時間</dt>
				<dd><?php echo esc_html( get_theme_mod( 'business_hours', '' ) ); ?></dd>
			</div>
		</dl>
	</div>
</section>

<section class="section section--contact" id="contact">
	<div class="container container--narrow">
		<h2 class="section__title">お問い合わせ</h2>
		<p class="section__lead">在庫確認・お見積り・ご来店予約など、お気軽にお電話ください。</p>

		<div class="contact-box">
			<p class="contact-box__label">お電話でのお問い合わせ</p>
			<a href="tel:<?php echo esc_attr( $phone_href ); ?>" class="contact-box__phone">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/image/tell.png' ); ?>" alt="電話" class="contact-box__phone-icon">
				<span><?php echo esc_html( $phone ); ?></span>
			</a>
			<?php if ( get_theme_mod( 'business_hours', '' ) ) : ?>
				<p class="contact-box__hours"><?php echo esc_html( get_theme_mod( 'business_hours', '' ) ); ?></p>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php
get_footer();
