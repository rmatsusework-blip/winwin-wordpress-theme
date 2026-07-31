<?php
/**
 * 見本データの投入
 *
 * WordPress を入れ直しても、このファイル1本で同じ状態に戻せるようにしてある。
 * 中身は実在の店の公開情報（料金表・営業情報・メニュー）で、作り話は入れていない。
 *
 * 使い方（テーマを有効化したあと）:
 *   npm run seed   ※ demo/blueprint.json から自動で呼ばれる
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

require_once ABSPATH . 'wp-admin/includes/image.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/media.php';

if ( get_option( 'winwin_demo_seeded' ) ) {
	echo "見本データはすでに入っています。\n";
	return;
}

define( 'WINWIN_MEDIA_DIR', '/demo/media' );

/* ------------------------------------------------------------------
 * 小さな道具
 * --------------------------------------------------------------- */

/**
 * 画像をメディアライブラリに入れて、添付IDを返す。
 *
 * @param string $rel_path /demo/media からの相対パス.
 * @param string $alt      代替テキスト.
 * @return int 添付ID（失敗したら0）.
 */
function winwin_seed_media( string $rel_path, string $alt = '' ): int {
	static $cache = array();
	if ( isset( $cache[ $rel_path ] ) ) {
		return $cache[ $rel_path ];
	}

	$source = WINWIN_MEDIA_DIR . '/' . ltrim( $rel_path, '/' );
	if ( ! file_exists( $source ) ) {
		echo "画像が見つかりません: {$source}\n";
		return 0;
	}

	$uploaded = wp_upload_bits( basename( $source ), null, file_get_contents( $source ) ); // phpcs:ignore WordPress.WP.AlternativeFunctions
	if ( ! empty( $uploaded['error'] ) ) {
		echo "取り込みに失敗: {$rel_path}\n";
		return 0;
	}

	$attachment_id = wp_insert_attachment(
		array(
			'post_mime_type' => $uploaded['type'],
			'post_title'     => $alt ? $alt : pathinfo( $source, PATHINFO_FILENAME ),
			'post_status'    => 'inherit',
		),
		$uploaded['file']
	);

	wp_update_attachment_metadata(
		$attachment_id,
		wp_generate_attachment_metadata( $attachment_id, $uploaded['file'] )
	);
	if ( $alt ) {
		update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alt );
	}

	$cache[ $rel_path ] = (int) $attachment_id;
	return (int) $attachment_id;
}

/**
 * 投稿を1件作る。
 *
 * @param string $post_type 投稿タイプ.
 * @param string $title     タイトル.
 * @param array  $args      order / content / meta / image / alt.
 * @return int 投稿ID.
 */
function winwin_seed_post( string $post_type, string $title, array $args = array() ): int {
	$post_id = wp_insert_post(
		array(
			'post_type'    => $post_type,
			'post_title'   => $title,
			'post_content' => $args['content'] ?? '',
			'post_status'  => 'publish',
			'menu_order'   => $args['order'] ?? 0,
			'post_date'    => $args['date'] ?? current_time( 'mysql' ),
		),
		true
	);

	if ( is_wp_error( $post_id ) ) {
		echo "作成に失敗: {$title}\n";
		return 0;
	}

	foreach ( $args['meta'] ?? array() as $key => $value ) {
		if ( '' !== $value ) {
			update_post_meta( $post_id, $key, $value );
		}
	}

	if ( ! empty( $args['image'] ) ) {
		$attachment_id = winwin_seed_media( $args['image'], $args['alt'] ?? $title );
		if ( $attachment_id ) {
			set_post_thumbnail( $post_id, $attachment_id );
		}
	}

	return (int) $post_id;
}

/**
 * 「¥3,000〜」の形にする。
 *
 * @param int  $yen  金額.
 * @param bool $from 「〜」を付けるか.
 * @return string
 */
function winwin_seed_yen( int $yen, bool $from = true ): string {
	return '¥' . number_format( $yen ) . ( $from ? '〜' : '' );
}

/* ------------------------------------------------------------------
 * サイトの基本設定
 * --------------------------------------------------------------- */

update_option( 'blogname', 'Dog Salon Win-Win' );
update_option( 'blogdescription', 'わんちゃんも、飼い主さんも、うれしいサロン。' );
update_option( 'timezone_string', 'Asia/Tokyo' );
update_option( 'date_format', 'Y年n月j日' );
update_option( 'start_of_week', 0 );
update_option( 'permalink_structure', '/%postname%/' );
flush_rewrite_rules();

// 最初から入っている見本の投稿・固定ページは片付ける。
foreach ( get_posts( array( 'post_type' => array( 'post', 'page' ), 'posts_per_page' => -1, 'post_status' => 'any' ) ) as $winwin_default ) {
	wp_delete_post( $winwin_default->ID, true );
}

/* ------------------------------------------------------------------
 * 固定ページ
 * --------------------------------------------------------------- */

$winwin_home = wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_title'  => 'ホーム',
		'post_name'   => 'home',
		'post_status' => 'publish',
	)
);

$winwin_menu_page = wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_title'  => '料金・メニュー',
		'post_name'   => 'menu',
		'post_status' => 'publish',
	)
);
update_post_meta( $winwin_menu_page, '_wp_page_template', 'template-menu.php' );

$winwin_news_page = wp_insert_post(
	array(
		'post_type'   => 'page',
		'post_title'  => 'お知らせ',
		'post_name'   => 'news',
		'post_status' => 'publish',
	)
);

update_option( 'show_on_front', 'page' );
update_option( 'page_on_front', $winwin_home );
update_option( 'page_for_posts', $winwin_news_page );

/* ------------------------------------------------------------------
 * ヘッダーのメニュー
 * --------------------------------------------------------------- */

$winwin_nav_id = wp_create_nav_menu( 'ヘッダー' );
if ( ! is_wp_error( $winwin_nav_id ) ) {
	$winwin_nav_items = array(
		array( 'お店について', home_url( '/#about' ) ),
		array( '料金・メニュー', get_permalink( $winwin_menu_page ) ),
		array( 'みんなの笑顔', home_url( '/gallery/' ) ),
		array( 'スタッフ', home_url( '/staff/' ) ),
		array( 'アクセス', home_url( '/#access' ) ),
	);
	foreach ( $winwin_nav_items as $winwin_item ) {
		wp_update_nav_menu_item(
			$winwin_nav_id,
			0,
			array(
				'menu-item-title'  => $winwin_item[0],
				'menu-item-url'    => $winwin_item[1],
				'menu-item-status' => 'publish',
				'menu-item-type'   => 'custom',
			)
		);
	}
	set_theme_mod( 'nav_menu_locations', array( 'primary' => $winwin_nav_id ) );
}

/* ------------------------------------------------------------------
 * トップの写真（順番は現行サイトと同じ）
 * --------------------------------------------------------------- */

$winwin_heroes = array(
	array( 'hero/hero-4.jpg', 'スタイを着けてにっこり笑うチワワ' ),
	array( 'hero/hero-5.jpg', 'こちらを見上げる笑顔のコーギー' ),
	array( 'hero/hero-2.jpg', 'しっぽを立てて歩く笑顔のポメラニアン' ),
	array( 'hero/hero-3.jpg', '窓辺のベンチのそばを歩くトイプードル' ),
);
foreach ( $winwin_heroes as $winwin_i => $winwin_hero ) {
	winwin_seed_post(
		'winwin_hero',
		$winwin_hero[1],
		array(
			'order' => $winwin_i + 1,
			'image' => $winwin_hero[0],
			'alt'   => $winwin_hero[1],
		)
	);
}

/* ------------------------------------------------------------------
 * 犬種別の料金（2024.3/1〜。2026-07時点も同額）
 * --------------------------------------------------------------- */

$winwin_prices = array(
	array( 'チワワ', 3000, 4000 ),
	array( 'ミニピン', 3000, null ),
	array( 'パグ', 3500, 4500 ),
	array( 'Fブルドッグ', 4000, null ),
	array( 'ダックス', 3500, 4500 ),
	array( 'ペキニーズ', 3500, 4500 ),
	array( 'パピヨン', 3500, 5500 ),
	array( 'ジャックラッセル', 3500, 5000 ),
	array( 'ヨークシャーテリア', 4000, 6000 ),
	array( 'マルチーズ', 4000, 6000 ),
	array( 'ポメラニアン', 4000, 6000 ),
	array( 'シーズー', 4500, 6000 ),
	array( 'キャバリア', 4500, 6000 ),
	array( 'T・プードル', 4500, 6000 ),
	array( 'M・シュナウザー', 4500, 6000 ),
	array( 'ビションフリーゼ', 5000, 6500 ),
	array( 'ウエスティ', 4500, 6000 ),
	array( 'ワイヤー', 4800, 6300 ),
	array( 'シェルティ', 5500, 7000 ),
	array( '柴', 5500, null ),
	array( 'コーギー', 5000, null ),
	array( 'A・コッカー', 6000, 7000 ),
	array( 'ラブラドール', 8500, null ),
	array( 'G・レトリバー', 9500, 12500 ),
	array( 'S・プードル', 12500, 18500 ),
);
foreach ( $winwin_prices as $winwin_i => $winwin_row ) {
	winwin_seed_post(
		'winwin_price',
		$winwin_row[0],
		array(
			'order' => $winwin_i + 1,
			'meta'  => array(
				'_winwin_shampoo' => winwin_seed_yen( $winwin_row[1] ),
				'_winwin_cut'     => null === $winwin_row[2] ? '' : winwin_seed_yen( $winwin_row[2] ),
			),
		)
	);
}

/* ------------------------------------------------------------------
 * オプション（スパ系・ケア系）
 * --------------------------------------------------------------- */

$winwin_spa = array(
	array(
		'BIOSHISUフラーレンスマスクコース',
		2000,
		'BIOSHISU',
		'海の恵みを使ったタラソ系トリートメントマスク。美容成分フラーレンにケラチン・セラミドを配合し、被毛にツヤとハリを与え、健やかな皮膚と被毛を保ちます。',
		'spa/fullerene-mask.jpg',
	),
	array(
		'BIOSHISU生シャンプーセラミドバスコース',
		1800,
		'BIOSHISU',
		'セラミド配合の生シャンプーで、うるおいを守りながらしっとり洗い上げるバスコース。乾燥や毛のパサつきが気になる子に。',
		'spa/ceramide-bath.jpg',
	),
	array(
		'炭酸浴',
		1050,
		'ZOIC',
		'ZOICの炭酸泉。弱酸性・無香料で、ヒアルロン酸などの保湿成分入り。きめ細かな炭酸が汚れやにおいをやさしくオフし、乾燥しがちな肌をいたわります。',
		'spa/tansan.jpg',
	),
	array(
		'ビーツピンクパック',
		1000,
		'',
		'ほんのりピンクのパックで被毛をいたわる、見た目もかわいいスパメニューです。',
		'spa/beets-pack.jpg',
	),
	array(
		'泡風呂',
		1000,
		'ZOIC',
		'ZOICのスキモシャンプーを使った泡風呂。濃密な泡がデリケートな皮膚と被毛をいたわりながら汚れをやさしく落とし、うるおいを与えます。',
		'spa/awaburo.jpg',
	),
);
foreach ( $winwin_spa as $winwin_i => $winwin_item ) {
	winwin_seed_post(
		'winwin_option',
		$winwin_item[0],
		array(
			'order'   => $winwin_i + 1,
			'content' => $winwin_item[3],
			'image'   => $winwin_item[4],
			'alt'     => $winwin_item[0],
			'meta'    => array(
				'_winwin_brand' => $winwin_item[2],
				'_winwin_price' => winwin_seed_yen( $winwin_item[1], false ),
				'_winwin_group' => 'spa',
			),
		)
	);
}

$winwin_care = array(
	array( '肛門バリカン', 300 ),
	array( '耳掃除', 500 ),
	array( '爪切り', 500 ),
	array( '足裏足回りセット', 500 ),
	array( '肛門絞り', 500 ),
	array( '髭カット', 500 ),
	array( '部分カット', 500 ),
);
foreach ( $winwin_care as $winwin_i => $winwin_item ) {
	winwin_seed_post(
		'winwin_option',
		$winwin_item[0],
		array(
			'order' => 10 + $winwin_i,
			'meta'  => array(
				'_winwin_price' => winwin_seed_yen( $winwin_item[1] ),
				'_winwin_group' => 'care',
			),
		)
	);
}

/* ------------------------------------------------------------------
 * 笑顔の壁
 * --------------------------------------------------------------- */

// ファイル ／ 写真の説明（＝代替テキスト）／ 札 ／ 札の文字 ／ 大きく貼る ／ 金テープ ／ 見せたい位置
$winwin_wall = array(
	array( 'wall/kanban-emika.jpg', '看板犬のエミカ', '看板犬', '看板犬 エミカ', true, false, '' ),
	array( 'wall/dog-1.jpg', '赤いリボンを付けたチワワ', '', '', false, true, '' ),
	array( 'wall/dog-28.jpg', 'ふわふわに仕上がったトイプードル', '', '', false, false, '' ),
	array( 'wall/dog-54.jpg', '窓辺で笑う柴犬', '', '', false, false, '' ),
	array( 'wall/dog-62.jpg', 'スタイを着けてにっこり笑うチワワ', '', '', false, true, '' ),
	array( 'wall/dog-7.jpg', 'カット後のヨークシャーテリア', '', '', false, false, '' ),
	array( 'wall/kanban-karl.jpg', '看板犬のカール', '看板犬', '看板犬 カール', false, false, '50% 18%' ),
	array( 'wall/dog-16.jpg', '節分の手作りブースで記念撮影', '季節の撮影', '', false, true, '' ),
	array( 'wall/dog-24.jpg', '青いスタイのポメラニアン', '', '', false, false, '' ),
	array( 'wall/dog-46.jpg', 'おすわりするトイプードル', '', '', false, false, '' ),
	array( 'wall/dog-68.jpg', 'カメラに寄ってきたコーギーミックス', '', '', false, false, '' ),
	array( 'wall/dog-2.jpg', '笑顔のシーズー', '', '', false, true, '' ),
	array( 'wall/dog-51.jpg', 'ひまわりの手作りブースで並ぶ柴犬2頭', '季節の撮影', '', false, false, '' ),
	array( 'wall/kanban-cruise.jpg', '看板犬のクルーズ', '看板犬', '看板犬 クルーズ', false, false, '50% 12%' ),
	array( 'wall/dog-55.jpg', 'フリルを付けた白い柴犬', '', '', false, false, '' ),
	array( 'wall/dog-38.jpg', 'カット後のポメラニアン、しっぽを立てて', '', '', false, false, '' ),
	array( 'wall/dog-49.jpg', 'ピンクのフリルのトイプードル', '', '', false, true, '' ),
	array( 'wall/dog-70.jpg', 'きりっとしたコーギー', '', '', false, false, '' ),
	array( 'wall/dog-71.jpg', 'かき氷の手作りブースで記念撮影', '季節の撮影', '', false, false, '' ),
	array( 'wall/kanban-melmo.jpg', '看板犬のメルモ', '看板犬', '看板犬 メルモ', false, false, '' ),
	array( 'wall/dog-5.jpg', 'フレンチブルドッグとジャックラッセル', '', '', false, true, '' ),
	array( 'wall/dog-56.jpg', '黒いトイプードル', '', '', false, false, '' ),
	array( 'wall/dog-72.jpg', 'おもちゃで遊ぶビションフリーゼ', '', '', false, false, '' ),
	array( 'wall/dog-40.jpg', 'ハロウィンの手作りブースで記念撮影', '季節の撮影', '', false, false, '' ),
	array( 'wall/dog-dachs.jpg', '見上げるミニチュアダックス', '', '', false, true, '' ),
);
foreach ( $winwin_wall as $winwin_i => $winwin_photo ) {
	$winwin_id = winwin_seed_post(
		'winwin_smile',
		$winwin_photo[1],
		array(
			'order' => $winwin_i + 1,
			'image' => $winwin_photo[0],
			'alt'   => $winwin_photo[1],
			'meta'  => array(
				'_winwin_caption' => $winwin_photo[3],
				'_winwin_big'     => $winwin_photo[4] ? '1' : '',
				'_winwin_tape'    => $winwin_photo[5] ? '1' : '',
				'_winwin_pos'     => $winwin_photo[6],
			),
		)
	);
	if ( $winwin_id && $winwin_photo[2] ) {
		wp_set_object_terms( $winwin_id, $winwin_photo[2], 'winwin_tag' );
	}
}

/* ------------------------------------------------------------------
 * 休業日（不定休なので、今日から先の日付を入れておく）
 * --------------------------------------------------------------- */

$winwin_closed = array(
	array( '+6 days', '' ),
	array( '+13 days', '' ),
	array( '+20 days', '研修のため' ),
	array( '+27 days', '' ),
);
foreach ( $winwin_closed as $winwin_i => $winwin_day ) {
	$winwin_date = wp_date( 'Y-m-d', strtotime( $winwin_day[0], current_time( 'timestamp' ) ) );
	winwin_seed_post(
		'winwin_closed',
		$winwin_date . ' のお休み',
		array(
			'order' => $winwin_i + 1,
			'meta'  => array(
				'_winwin_date' => $winwin_date,
				'_winwin_note' => $winwin_day[1],
			),
		)
	);
}

/* ------------------------------------------------------------------
 * お知らせ
 * --------------------------------------------------------------- */

$winwin_news = array(
	array(
		'ホームページを新しくしました',
		"Dog Salon Win-Win のホームページを新しくしました。\n犬種別の料金表、スパ・ケアのオプション、お休みの予定をまとめてご覧いただけます。ご予約はこれまでどおり LINE・お電話で承っています。",
		'-2 days',
	),
	array(
		'新しいオプション「泡風呂」を始めました',
		"濃密な泡でやさしく洗い上げる「泡風呂」を始めました。料金は ¥1,000 です。\nデリケートな皮膚と被毛をいたわりながら、汚れをやさしく落とします。トリミングと同じ日に受けていただけます。",
		'-16 days',
	),
	array(
		'新規のご予約受付について',
		"現在、新規のご予約受付を一時お休みしています。\nいつも通ってくださっているわんちゃんのご予約は、これまでどおり LINE・お電話で承っています。再開の際はこちらでお知らせします。",
		'-40 days',
	),
);
foreach ( $winwin_news as $winwin_item ) {
	winwin_seed_post(
		'post',
		$winwin_item[0],
		array(
			'content' => $winwin_item[1],
			'date'    => wp_date( 'Y-m-d H:i:s', strtotime( $winwin_item[2], current_time( 'timestamp' ) ) ),
		)
	);
}

/* ------------------------------------------------------------------
 * スタッフ（実際の自己紹介が届くまでは枠だけ。作り話は置かない）
 * --------------------------------------------------------------- */

winwin_seed_post( 'winwin_staff', '伊藤 鈴夏', array( 'order' => 1 ) );
winwin_seed_post( 'winwin_staff', '松下 茉鈴', array( 'order' => 2 ) );

update_option( 'winwin_demo_seeded', '1' );

echo "見本データを入れました。\n";
