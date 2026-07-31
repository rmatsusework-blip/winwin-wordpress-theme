<?php
/**
 * 管理画面の言い換えと片付け
 *
 * 更新するのは店のスタッフで、WordPress の言葉づかいには慣れていない。
 * 「投稿」ではなく「お知らせ」と出す、使わない項目は隠す、といった調整をここに置く。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

/**
 * 「投稿」を「お知らせ」と呼ぶ。
 */
function winwin_rename_posts(): void {
	global $wp_post_types;
	if ( empty( $wp_post_types['post'] ) ) {
		return;
	}
	$labels                     = $wp_post_types['post']->labels;
	$labels->name               = 'お知らせ';
	$labels->singular_name      = 'お知らせ';
	$labels->menu_name          = 'お知らせ';
	$labels->name_admin_bar     = 'お知らせ';
	$labels->add_new            = 'お知らせを追加';
	$labels->add_new_item       = 'お知らせを追加';
	$labels->edit_item          = 'お知らせを編集';
	$labels->all_items          = 'お知らせ一覧';
	$labels->not_found          = 'お知らせはまだありません';
}
add_action( 'init', 'winwin_rename_posts', 20 );

/**
 * 使わないメニューを隠す（消してはいない。必要になれば1行外すだけ）。
 */
function winwin_hide_menus(): void {
	remove_menu_page( 'edit-comments.php' );
	remove_menu_page( 'edit.php?post_type=post&page=post-tags' );
}
add_action( 'admin_menu', 'winwin_hide_menus', 999 );

/**
 * お知らせにコメント欄を出さない。
 */
function winwin_disable_comments(): void {
	remove_post_type_support( 'post', 'comments' );
	remove_post_type_support( 'page', 'comments' );
}
add_action( 'init', 'winwin_disable_comments' );

/**
 * 編集画面の上に、その画面で何をするのかを一言だけ出す。
 */
function winwin_editor_notice(): void {
	$screen = get_current_screen();
	if ( ! $screen ) {
		return;
	}

	$notes = array(
		'winwin_price'  => 'タイトルに犬種名（例: チワワ）を入れ、料金を記入して「公開」を押すと、料金ページの表に並びます。並び順は「順序」の数字で決まります。',
		'winwin_option' => 'スパ系・ケア系のオプションです。写真を入れるとスパの紹介欄に大きく出ます。',
		'winwin_closed' => 'お休みの日を1日ずつ登録します。過ぎた日はサイトに出なくなるので、消さずに残して構いません。',
		'winwin_smile'  => 'アイキャッチ画像に写真を1枚入れてください。タイトルはわんちゃんのお名前です。',
		'winwin_staff'  => 'アイキャッチ画像がスタッフの写真になります。',
		'winwin_hero'   => 'トップページの大きな写真です。順序の数字の順に、ゆっくり入れ替わります。',
	);

	if ( 'edit' !== $screen->base && 'post' !== $screen->base ) {
		return;
	}
	if ( empty( $notes[ $screen->post_type ] ) ) {
		return;
	}

	printf(
		'<div class="notice notice-info"><p>%s</p></div>',
		esc_html( $notes[ $screen->post_type ] )
	);
}
add_action( 'admin_notices', 'winwin_editor_notice' );

/**
 * 料金・休業日のタイトル欄に、何を書くのか出しておく。
 *
 * @param string  $title 既定の文言.
 * @param WP_Post $post  投稿.
 * @return string
 */
function winwin_title_placeholder( string $title, WP_Post $post ): string {
	return match ( $post->post_type ) {
		'winwin_price'  => '犬種名（例: チワワ）',
		'winwin_option' => 'メニュー名（例: 炭酸浴）',
		'winwin_closed' => 'メモ（例: 8月の第2月曜）',
		'winwin_smile'  => 'わんちゃんのお名前',
		'winwin_staff'  => 'スタッフのお名前',
		'winwin_hero'   => '写真の説明（例: シャンプー中のトイプードル）',
		default         => $title,
	};
}
add_filter( 'enter_title_here', 'winwin_title_placeholder', 10, 2 );
