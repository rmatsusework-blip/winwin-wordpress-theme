<?php
/**
 * テーマの基本設定
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

/**
 * テーマサポートとメニュー位置の登録。
 */
function winwin_setup(): void {
	load_theme_textdomain( 'winwin', WINWIN_DIR . '/languages' );

	// <title> は WordPress に任せる（テーマ側で <title> を書かない）。
	add_theme_support( 'title-tag' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	add_theme_support(
		'html5',
		array( 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 81,
			'width'       => 104,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'ヘッダーのメニュー', 'winwin' ),
		)
	);

	// 一覧の切り抜き。ヒーローは横長、笑顔の壁は正方形で揃える。
	add_image_size( 'winwin-hero', 2048, 1152, true );
	add_image_size( 'winwin-square', 800, 800, true );
	set_post_thumbnail_size( 1200, 900, true );
}
add_action( 'after_setup_theme', 'winwin_setup' );

/**
 * 本文の抜粋の長さと末尾。
 *
 * @param int $length 既定の語数.
 * @return int
 */
function winwin_excerpt_length( int $length ): int {
	return 80;
}
add_filter( 'excerpt_length', 'winwin_excerpt_length' );

/**
 * 抜粋の末尾を三点リーダに。
 *
 * @param string $more 既定の末尾.
 * @return string
 */
function winwin_excerpt_more( string $more ): string {
	return '…';
}
add_filter( 'excerpt_more', 'winwin_excerpt_more' );

/**
 * body に「ヒーローを持つページか」の目印を付ける。
 * ヘッダーを写真の上に重ねる CSS がこの目印で切り替わる。
 *
 * @param array $classes body のクラス.
 * @return array
 */
function winwin_body_classes( array $classes ): array {
	if ( is_front_page() ) {
		$classes[] = 'has-hero';
	}
	return $classes;
}
add_filter( 'body_class', 'winwin_body_classes' );

/**
 * この店のサイトでは使わない機能を止める。
 * 絵文字の変換スクリプトは体感速度に効くわりに使い道がない。
 */
function winwin_trim_head(): void {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'rsd_link' );
}
add_action( 'init', 'winwin_trim_head' );
