<?php
/**
 * CSS / JS / フォントの読み込み
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

/**
 * ファイルの更新時刻をバージョンに使う。
 * 直したのに古い CSS がキャッシュされたまま、という事故を防ぐ。
 *
 * @param string $rel_path テーマからの相対パス.
 * @return string
 */
function winwin_asset_version( string $rel_path ): string {
	$file = WINWIN_DIR . '/' . ltrim( $rel_path, '/' );
	return file_exists( $file ) ? (string) filemtime( $file ) : WINWIN_VERSION;
}

/**
 * 公開側の読み込み。
 */
function winwin_enqueue_assets(): void {
	// Google Fonts（4書体・OFL）。表示は swap で、文字が出るまで待たせない。
	wp_enqueue_style(
		'winwin-fonts',
		'https://fonts.googleapis.com/css2?family=Zen+Kaku+Gothic+New:wght@500;700&family=Zen+Maru+Gothic:wght@700&family=Noto+Sans+JP:wght@400;500&family=Cormorant+Garamond:wght@500;600&display=swap',
		array(),
		null // phpcs:ignore WordPress.WP.EnqueuedResourceParameters.MissingVersion -- 外部CDNにクエリを足さない.
	);

	wp_enqueue_style(
		'winwin-main',
		WINWIN_URI . '/assets/css/main.css',
		array( 'winwin-fonts' ),
		winwin_asset_version( 'assets/css/main.css' )
	);

	wp_enqueue_script(
		'winwin-main',
		WINWIN_URI . '/assets/js/main.js',
		array(),
		winwin_asset_version( 'assets/js/main.js' ),
		array( 'strategy' => 'defer' )
	);
}
add_action( 'wp_enqueue_scripts', 'winwin_enqueue_assets' );

/**
 * フォントの取得を1往復ぶん早める。
 */
function winwin_resource_hints( array $urls, string $relation ): array {
	if ( 'preconnect' === $relation ) {
		$urls[] = array(
			'href'        => 'https://fonts.gstatic.com',
			'crossorigin' => 'anonymous',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'winwin_resource_hints', 10, 2 );
