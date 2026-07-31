<?php
/**
 * 店のスタッフが更新するものを、種類ごとに置き場所として作る。
 *
 * 「お知らせ」は WordPress の投稿をそのまま使い、
 * 性質が違う4つ（料金・スタッフ・笑顔の壁・休業日）だけカスタム投稿にしている。
 * 増やすときはこのファイルに1つ足すだけで済む形にした。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

/**
 * カスタム投稿タイプの登録。
 */
function winwin_register_post_types(): void {
	// 料金表（犬種ごと）。並び順を手で入れ替えられるよう page-attributes を付ける。
	register_post_type(
		'winwin_price',
		array(
			'labels'        => winwin_pt_labels( '料金', '犬種' ),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-list-view',
			'menu_position' => 21,
			'supports'      => array( 'title', 'page-attributes' ),
			'has_archive'   => false,
			'rewrite'       => false,
		)
	);

	// オプション（スパ系・ケア系）。
	register_post_type(
		'winwin_option',
		array(
			'labels'        => winwin_pt_labels( 'オプション', 'オプション' ),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-buddicons-topics',
			'menu_position' => 22,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'has_archive'   => false,
			'rewrite'       => false,
		)
	);

	// スタッフ紹介。
	register_post_type(
		'winwin_staff',
		array(
			'labels'        => winwin_pt_labels( 'スタッフ', 'スタッフ' ),
			'public'        => true,
			'publicly_queryable' => true,
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-groups',
			'menu_position' => 23,
			'supports'      => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'staff' ),
		)
	);

	// 笑顔の壁（写真1枚＝1件）。
	register_post_type(
		'winwin_smile',
		array(
			'labels'        => winwin_pt_labels( '笑顔の壁', '写真' ),
			'public'        => true,
			'exclude_from_search' => true, // 検索結果に写真1枚だけの薄いページを出さない.
			'show_in_rest'  => true,
			'menu_icon'     => 'dashicons-format-image',
			'menu_position' => 24,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'gallery' ),
		)
	);

	// 休業日（不定休のため、日付を1件ずつ登録する）。
	register_post_type(
		'winwin_closed',
		array(
			'labels'        => winwin_pt_labels( '休業日', '休業日' ),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => false,
			'menu_icon'     => 'dashicons-calendar-alt',
			'menu_position' => 25,
			'supports'      => array( 'title' ),
			'has_archive'   => false,
			'rewrite'       => false,
		)
	);

	// トップの大きな写真（差し替え用）。
	register_post_type(
		'winwin_hero',
		array(
			'labels'        => winwin_pt_labels( 'トップ写真', '写真' ),
			'public'        => false,
			'show_ui'       => true,
			'show_in_menu'  => true,
			'show_in_rest'  => false,
			'menu_icon'     => 'dashicons-cover-image',
			'menu_position' => 26,
			'supports'      => array( 'title', 'thumbnail', 'page-attributes' ),
			'has_archive'   => false,
			'rewrite'       => false,
		)
	);
}
add_action( 'init', 'winwin_register_post_types' );

/**
 * ラベルの型。同じ文言を6回書かないための小さな組み立て。
 *
 * @param string $plural   メニューに出る名前.
 * @param string $singular 1件を指す言葉.
 * @return array
 */
function winwin_pt_labels( string $plural, string $singular ): array {
	return array(
		'name'               => $plural,
		'singular_name'      => $singular,
		'menu_name'          => $plural,
		'add_new'            => sprintf( '%sを追加', $singular ),
		'add_new_item'       => sprintf( '%sを追加', $singular ),
		'edit_item'          => sprintf( '%sを編集', $singular ),
		'new_item'           => sprintf( '新しい%s', $singular ),
		'view_item'          => sprintf( '%sを見る', $singular ),
		'search_items'       => sprintf( '%sを探す', $plural ),
		'not_found'          => sprintf( '%sはまだありません', $plural ),
		'not_found_in_trash' => sprintf( 'ゴミ箱に%sはありません', $plural ),
		'all_items'          => sprintf( '%s一覧', $plural ),
	);
}

/**
 * 笑顔の壁に「看板犬」などの札を付けられるようにする。
 */
function winwin_register_taxonomies(): void {
	register_taxonomy(
		'winwin_tag',
		array( 'winwin_smile' ),
		array(
			'labels'            => array(
				'name'          => '写真の札',
				'singular_name' => '札',
				'add_new_item'  => '札を追加',
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_rest'      => true,
			'hierarchical'      => false,
		)
	);
}
add_action( 'init', 'winwin_register_taxonomies' );

/**
 * 並び順は「順序」の数字で。管理画面の一覧も同じ順に見えるようにする。
 *
 * @param WP_Query $query 実行前のクエリ.
 */
function winwin_order_by_menu_order( WP_Query $query ): void {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}
	$ordered = array( 'winwin_price', 'winwin_option', 'winwin_staff', 'winwin_smile', 'winwin_hero' );
	if ( in_array( $query->get( 'post_type' ), $ordered, true ) && ! $query->get( 'orderby' ) ) {
		$query->set( 'orderby', 'menu_order' );
		$query->set( 'order', 'ASC' );
	}
}
add_action( 'pre_get_posts', 'winwin_order_by_menu_order' );

/**
 * 写真1枚だけの個別ページは持たせず、一覧へ送る。
 * 「みんなの笑顔」は壁として並んでいることに意味があり、1枚ずつのページには用がない。
 */
function winwin_redirect_smile_single(): void {
	if ( is_singular( 'winwin_smile' ) ) {
		wp_safe_redirect( get_post_type_archive_link( 'winwin_smile' ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'winwin_redirect_smile_single' );

/**
 * 公開側の一覧も「順序」で並べ、ページ送りで切れないようにする。
 *
 * @param WP_Query $query 実行前のクエリ.
 */
function winwin_front_queries( WP_Query $query ): void {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_post_type_archive( array( 'winwin_smile', 'winwin_staff' ) ) ) {
		$query->set( 'orderby', 'menu_order' );
		$query->set( 'order', 'ASC' );
		$query->set( 'posts_per_page', -1 );
	}
}
add_action( 'pre_get_posts', 'winwin_front_queries' );
