<?php
/**
 * Theme setup, custom post types, ACF field groups and customizer settings.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PROJECT_THEME_VERSION', '1.0.0' );

/* ------------------------------------------------------------------------
 * Theme setup
 * ---------------------------------------------------------------------- */
function project_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'automatic-feed-links' );

	register_nav_menus(
		array(
			'primary' => 'メインナビゲーション',
		)
	);

	add_image_size( 'car-thumb', 600, 400, true );
	add_image_size( 'car-large', 1000, 667, true );
	add_image_size( 'news-thumb', 400, 300, true );
}
// フック: after_setup_theme — テーマ機能(add_theme_support等)やメニュー・画像サイズは、init より前のこのタイミングで登録する。
add_action( 'after_setup_theme', 'project_theme_setup' );

/* ------------------------------------------------------------------------
 * Assets
 * ---------------------------------------------------------------------- */
function project_enqueue_assets() {
	wp_enqueue_style( 'project-style', get_stylesheet_uri(), array(), PROJECT_THEME_VERSION );
	wp_enqueue_script( 'project-main', get_template_directory_uri() . '/js/main.js', array(), PROJECT_THEME_VERSION, true );
}
// フック: wp_enqueue_scripts — フロント側の CSS/JS はこのフックでのみ読み込む(head 直書き禁止)。
add_action( 'wp_enqueue_scripts', 'project_enqueue_assets' );

/* ------------------------------------------------------------------------
 * Custom Post Type: 中古車 (car)
 * ---------------------------------------------------------------------- */
function project_register_car_cpt() {
	$labels = array(
		'name'               => '中古車',
		'singular_name'      => '中古車',
		'add_new_item'       => '中古車を追加',
		'edit_item'          => '中古車を編集',
		'new_item'           => '新規中古車',
		'view_item'          => '中古車を表示',
		'search_items'       => '中古車を検索',
		'not_found'          => '中古車が見つかりません',
		'all_items'          => '中古車一覧',
		'menu_name'          => '中古車',
	);

	register_post_type(
		'car',
		array(
			'labels'        => $labels,
			'public'        => true,
			'menu_icon'     => 'dashicons-car',
			'menu_position' => 5,
			'supports'      => array( 'title', 'thumbnail' ),
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'cars', 'with_front' => false ),
			'show_in_rest'  => true,
		)
	);
}
// フック: init — カスタム投稿タイプの登録は毎リクエスト init で行うのが WordPress の仕様。
add_action( 'init', 'project_register_car_cpt' );

/* ------------------------------------------------------------------------
 * Custom Post Type: news (お知らせ)
 * ---------------------------------------------------------------------- */
function project_register_news_cpt() {
	$labels = array(
		'name'               => 'お知らせ',
		'singular_name'      => 'お知らせ',
		'add_new_item'       => 'お知らせを追加',
		'edit_item'          => 'お知らせを編集',
		'new_item'           => '新規お知らせ',
		'view_item'          => 'お知らせを表示',
		'search_items'       => 'お知らせを検索',
		'not_found'          => 'お知らせが見つかりません',
		'all_items'          => 'お知らせ一覧',
		'menu_name'          => 'お知らせ',
	);

	register_post_type(
		'news',
		array(
			'labels'        => $labels,
			'public'        => true,
			'menu_icon'     => 'dashicons-megaphone',
			'menu_position' => 6,
			'supports'      => array( 'title', 'thumbnail' ),
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'news', 'with_front' => false ),
			'show_in_rest'  => true,
		)
	);
}
// フック: init — 同上(お知らせ用カスタム投稿タイプ)。
add_action( 'init', 'project_register_news_cpt' );

/* ------------------------------------------------------------------------
 * News type options (種類タグ)
 * ---------------------------------------------------------------------- */
function project_news_type_options() {
	return array(
		'お知らせ'   => 'お知らせ',
		'キャンペーン' => 'キャンペーン',
		'入荷情報'   => '入荷情報',
		'メンテナンス' => 'メンテナンス',
	);
}

/* ------------------------------------------------------------------------
 * ACF field groups: 中古車情報・お知らせ情報
 * ---------------------------------------------------------------------- */
function project_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	acf_add_local_field_group(
		array(
			'key'      => 'group_project_car',
			'title'    => '中古車情報',
			'fields'   => array(
				array(
					'key'   => 'field_project_car_company',
					'name'  => 'car_company',
					'label' => '取扱店舗（社名）',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_project_car_maker',
					'name'  => 'car_maker',
					'label' => 'メーカー',
					'type'  => 'text',
					'placeholder' => '例：トヨタ',
				),
				array(
					'key'   => 'field_project_car_model',
					'name'  => 'car_model',
					'label' => '型式',
					'type'  => 'text',
					'placeholder' => '例：NZE141',
				),
				array(
					'key'   => 'field_project_car_price',
					'name'  => 'car_price',
					'label' => '価格（万円）',
					'type'  => 'number',
					'step'  => 0.1,
					'min'   => 0,
					'placeholder' => '例：128',
				),
				array(
					'key'          => 'field_project_car_description',
					'name'         => 'car_description',
					'label'        => '車両説明',
					'instructions' => '中古車詳細ページの本文として表示されます。',
					'type'         => 'textarea',
					'rows'         => 8,
					'new_lines'    => 'wpautop',
				),
				array(
					'key'           => 'field_project_car_image_1',
					'name'          => 'car_image_1',
					'label'         => '車両画像 1枚目（メイン）',
					'instructions'  => '一覧・詳細ページのメイン画像として使用されます。',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
				),
				array(
					'key'           => 'field_project_car_image_2',
					'name'          => 'car_image_2',
					'label'         => '車両画像 2枚目',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
				),
				array(
					'key'           => 'field_project_car_image_3',
					'name'          => 'car_image_3',
					'label'         => '車両画像 3枚目',
					'type'          => 'image',
					'return_format' => 'id',
					'preview_size'  => 'thumbnail',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'car',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'      => 'group_project_news',
			'title'    => 'お知らせ情報',
			'fields'   => array(
				array(
					'key'           => 'field_project_news_type',
					'name'          => 'news_type',
					'label'         => '種類タグ',
					'type'          => 'select',
					'choices'       => project_news_type_options(),
					'default_value' => 'お知らせ',
					'allow_null'    => 0,
					'multiple'      => 0,
					'ui'            => 0,
				),
				array(
					'key'          => 'field_project_news_content',
					'name'         => 'news_content',
					'label'        => '本文',
					'instructions' => 'お知らせ詳細ページの本文として表示されます。',
					'type'         => 'textarea',
					'rows'         => 8,
					'new_lines'    => 'wpautop',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'news',
					),
				),
			),
		)
	);
}
// フック: acf/init — ACF自身の初期化完了後に発火するACF専用フック。init だと acf_add_local_field_group() が未定義でエラーになるためこちらを使う。
add_action( 'acf/init', 'project_register_acf_fields' );

/* ------------------------------------------------------------------------
 * Helpers
 * ---------------------------------------------------------------------- */
function project_get_car_meta( $post_id ) {
	return array(
		'company'     => get_field( 'car_company', $post_id ),
		'maker'       => get_field( 'car_maker', $post_id ),
		'model'       => get_field( 'car_model', $post_id ),
		'price'       => get_field( 'car_price', $post_id ),
		'description' => get_field( 'car_description', $post_id ),
	);
}

function project_get_car_images( $post_id ) {
	$images = array();

	foreach ( array( 'car_image_1', 'car_image_2', 'car_image_3' ) as $field_name ) {
		$image_id = get_field( $field_name, $post_id );
		if ( ! empty( $image_id ) ) {
			$images[] = (int) $image_id;
		}
	}

	return $images;
}

function project_get_car_main_image_id( $post_id ) {
	$images = project_get_car_images( $post_id );
	return ! empty( $images ) ? (int) $images[0] : 0;
}

function project_format_price( $price ) {
	if ( '' === $price || null === $price ) {
		return 'お問い合わせください';
	}

	$number = (float) $price;
	$display = ( floor( $number ) == $number ) ? number_format( $number ) : number_format( $number, 1 );

	return $display . '万円';
}

function project_news_type_label( $post_id ) {
	$type = get_field( 'news_type', $post_id );
	return $type ? $type : 'お知らせ';
}

function project_get_news_content( $post_id ) {
	return get_field( 'news_content', $post_id );
}

/* ------------------------------------------------------------------------
 * Nav menu fallback (used until an admin assigns a menu under 外観 > メニュー)
 * ---------------------------------------------------------------------- */
function project_nav_fallback() {
	$items = array(
		array( 'label' => 'News', 'url' => get_post_type_archive_link( 'news' ) ),
		array( 'label' => '中古車一覧', 'url' => get_post_type_archive_link( 'car' ) ),
		array( 'label' => '会社概要', 'url' => home_url( '/#company' ) ),
		array( 'label' => 'お問い合わせ', 'url' => home_url( '/#contact' ) ),
	);

	echo '<ul id="primary-menu" class="nav-menu">';
	foreach ( $items as $item ) {
		printf( '<li class="menu-item"><a href="%s">%s</a></li>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
	}
	echo '</ul>';
}

/* ------------------------------------------------------------------------
 * Customizer: 会社情報・連絡先（都度編集できるようにする）
 * ---------------------------------------------------------------------- */
function project_customize_register( $wp_customize ) {
	$wp_customize->add_section(
		'project_company_info',
		array(
			'title'    => '会社情報・連絡先',
			'priority' => 30,
		)
	);

	$fields = array(
		'company_name'        => array( '会社名', '株式会社〇〇〇コーポレーション' ),
		'company_postal'      => array( '郵便番号', '000-0000' ),
		'company_address'     => array( '所在地', '東京都千代田区〇〇1-2-3' ),
		'company_established' => array( '設立', '2001年4月' ),
		'company_ceo'         => array( '代表者', '代表取締役　山田 太郎' ),
		'company_business'    => array( '事業内容', '中古車販売・買取・整備・鈑金' ),
		'business_hours'      => array( '営業時間', '10:00〜19:00（水曜定休）' ),
		'company_phone'       => array( '電話番号', '000-0000-0000' ),
	);

	foreach ( $fields as $key => $data ) {
		$wp_customize->add_setting(
			$key,
			array(
				'default'           => $data[1],
				'sanitize_callback' => 'sanitize_text_field',
			)
		);
		$wp_customize->add_control(
			$key,
			array(
				'label'   => $data[0],
				'section' => 'project_company_info',
				'type'    => 'text',
			)
		);
	}
}
// フック: customize_register — 外観 > カスタマイズ 画面に「会社情報・連絡先」セクションを追加する。
add_action( 'customize_register', 'project_customize_register' );

/* ------------------------------------------------------------------------
 * Misc cleanup
 * ---------------------------------------------------------------------- */
// フック: excerpt_more — 抜粋(the_excerpt)末尾の "[...]" を "…" に置き換えるフィルター。
add_filter( 'excerpt_more', function () {
	return '…';
} );
