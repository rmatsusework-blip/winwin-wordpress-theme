<?php
/**
 * テンプレートから呼ぶ小さな部品
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

/**
 * メニューが未設定のときに出す既定のナビ。
 * 引き渡した直後に「メニューが空でヘッダーが消える」ことがないようにしている。
 */
function winwin_default_nav(): void {
	$items = array(
		home_url( '/#about' )   => 'お店について',
		home_url( '/menu/' )    => '料金・メニュー',
		home_url( '/gallery/' ) => 'みんなの笑顔',
		home_url( '/staff/' )   => 'スタッフ',
		home_url( '/#access' )  => 'アクセス',
	);
	echo '<ul class="nav-list">';
	foreach ( $items as $url => $label ) {
		printf(
			'<li><a href="%1$s"><span class="nav-link">%2$s</span></a></li>',
			esc_url( $url ),
			esc_html( $label )
		);
	}
	echo '</ul>';
}

/**
 * セクションの見出しリボン。
 * 左端から伸びる帯・右端だけ丸・金のヘアライン縁。全セクション共通の装置。
 *
 * @param string $label 英字ラベル（MENU / ABOUT など）.
 */
function winwin_section_title( string $label ): void {
	printf(
		'<div class="section-ribbon"><span class="en-label">%1$s</span><span class="ribbon-rule" aria-hidden="true"></span>%2$s</div>',
		esc_html( $label ),
		winwin_paw_mark( 'ribbon-paw' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 下で組み立てた固定のSVG.
	);
}

/**
 * 肉球ひとつ。「このセクションから、わんちゃんが歩き出す」道しるべ。
 *
 * @param string $class クラス名.
 * @return string SVG.
 */
function winwin_paw_mark( string $class = '' ): string {
	return sprintf(
		'<svg class="%s" viewBox="0 0 20 20" aria-hidden="true" role="presentation" focusable="false">%s</svg>',
		esc_attr( $class ),
		winwin_paw_shape( 10, 10, 12, 1.05 )
	);
}

/**
 * 歩いていく足あと3歩。セクションの切れ目に置く。
 *
 * @param string $class クラス名.
 * @return string SVG.
 */
function winwin_paw_trail( string $class = '' ): string {
	return sprintf(
		'<svg class="%s" viewBox="0 0 120 30" aria-hidden="true" role="presentation" focusable="false">%s%s%s</svg>',
		esc_attr( $class ),
		winwin_paw_shape( 20, 19, 18, 0.9 ),
		winwin_paw_shape( 58, 11, 8, 0.95 ),
		winwin_paw_shape( 98, 17, 22, 0.9 )
	);
}

/**
 * 肉球ひとつぶんの図形（掌球1・指球4）。
 *
 * @param float $x     位置X.
 * @param float $y     位置Y.
 * @param float $r     回転.
 * @param float $scale 大きさ.
 * @return string
 */
function winwin_paw_shape( float $x, float $y, float $r, float $scale ): string {
	$pads = array(
		array( -4.4, -1.4 ),
		array( -1.5, -3.1 ),
		array( 1.5, -3.1 ),
		array( 4.4, -1.4 ),
	);
	$out = sprintf( '<g transform="translate(%1$s %2$s) rotate(%3$s) scale(%4$s)" fill="currentColor">', $x, $y, $r, $scale );
	$out .= '<ellipse cx="0" cy="3.2" rx="3.4" ry="2.7"/>';
	foreach ( $pads as list( $cx, $cy ) ) {
		$out .= sprintf( '<ellipse cx="%1$s" cy="%2$s" rx="1.5" ry="2"/>', $cx, $cy );
	}
	return $out . '</g>';
}

/**
 * 今日以降の休業日を取り出す。
 *
 * @param int $limit 何件まで.
 * @return array<int, array{date: string, note: string}>
 */
function winwin_closed_days( int $limit = 8 ): array {
	$posts = get_posts(
		array(
			'post_type'      => 'winwin_closed',
			'posts_per_page' => 200,
			'meta_key'       => '_winwin_date', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key -- 件数が少なく実害がない.
			'orderby'        => 'meta_value',
			'order'          => 'ASC',
			'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
				array(
					'key'     => '_winwin_date',
					'value'   => current_time( 'Y-m-d' ),
					'compare' => '>=',
					'type'    => 'DATE',
				),
			),
		)
	);

	$days = array();
	foreach ( $posts as $post ) {
		$days[] = array(
			'date' => (string) get_post_meta( $post->ID, '_winwin_date', true ),
			'note' => (string) get_post_meta( $post->ID, '_winwin_note', true ),
		);
		if ( count( $days ) >= $limit ) {
			break;
		}
	}
	return $days;
}

/**
 * 「8/3(月)」の形にする。
 *
 * @param string $ymd YYYY-MM-DD.
 * @return string
 */
function winwin_format_day( string $ymd ): string {
	$time = strtotime( $ymd . ' 00:00:00' );
	if ( ! $time ) {
		return $ymd;
	}
	$youbi = array( '日', '月', '火', '水', '木', '金', '土' );
	return sprintf(
		'%1$d/%2$d(%3$s)',
		(int) wp_date( 'n', $time ),
		(int) wp_date( 'j', $time ),
		$youbi[ (int) wp_date( 'w', $time ) ]
	);
}

/**
 * 指定した投稿タイプを順序どおりに取り出す。
 *
 * @param string $post_type 投稿タイプ.
 * @param int    $limit     件数（-1で全部）.
 * @return WP_Post[]
 */
function winwin_get_items( string $post_type, int $limit = -1 ): array {
	return get_posts(
		array(
			'post_type'      => $post_type,
			'posts_per_page' => $limit,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'ASC',
			),
		)
	);
}

/**
 * 丸ボタン。
 *
 * @param string $url   行き先.
 * @param string $label 文言.
 * @param string $style fill（塗り）／line（線）／quiet（薄い線）.
 * @param bool   $blank 別タブで開くか.
 */
function winwin_button( string $url, string $label, string $style = 'fill', bool $blank = false ): void {
	printf(
		'<a class="btn btn-%1$s" href="%2$s"%3$s>%4$s</a>',
		esc_attr( $style ),
		esc_url( $url ),
		$blank ? ' target="_blank" rel="noopener"' : '',
		esc_html( $label )
	);
}

/* -------------------------------------------------------------------------
 * 笑顔の壁
 * 「お店の壁に貼られたプリント写真」＝白フチ・影・わずかな傾き。
 * 傾きと位置のズレは番号から決めていて毎回同じになる（乱数だと再読み込みのたびに動いてしまう）。
 * ---------------------------------------------------------------------- */

/**
 * 貼った手の揺らぎ。
 *
 * @param int $i 何枚目か.
 * @return array{tilt: int, dx: int, dy: int}
 */
function winwin_wall_jitter( int $i ): array {
	return array(
		'tilt' => ( ( $i * 37 ) % 9 ) - 4,   // -4〜+4度.
		'dx'   => ( ( $i * 53 ) % 17 ) - 8,  // -8〜+8px.
		'dy'   => ( ( $i * 29 ) % 25 ) - 12, // -12〜+12px.
	);
}

/**
 * 壁を出す。
 *
 * @param WP_Post[] $photos 写真.
 */
function winwin_smile_wall( array $photos ): void {
	if ( ! $photos ) {
		echo '<p class="muted">写真は準備中です。</p>';
		return;
	}

	echo '<div class="smile-wall">';
	foreach ( $photos as $i => $photo ) {
		$jitter  = winwin_wall_jitter( $i );
		$big     = '1' === get_post_meta( $photo->ID, '_winwin_big', true );
		$tape    = '1' === get_post_meta( $photo->ID, '_winwin_tape', true );
		$caption = (string) get_post_meta( $photo->ID, '_winwin_caption', true );
		$pos     = (string) get_post_meta( $photo->ID, '_winwin_pos', true );
		$zoom    = (float) get_post_meta( $photo->ID, '_winwin_zoom', true );

		$final = sprintf( 'rotate(%1$ddeg) translate(%2$dpx, %3$dpx)', $jitter['tilt'], $jitter['dx'], $jitter['dy'] );
		// 現れる前は、少し下から。
		$start = sprintf( 'rotate(%1$ddeg) translate(%2$dpx, %3$dpx)', $jitter['tilt'], $jitter['dx'], $jitter['dy'] + 16 );

		$image_style = $pos ? 'object-position:' . esc_attr( $pos ) . ';' : '';
		if ( $zoom > 1 ) {
			$image_style .= sprintf(
				'transform:scale(%1$s);transform-origin:%2$s;',
				esc_attr( (string) $zoom ),
				esc_attr( $pos ? $pos : '50% 50%' )
			);
		}

		printf(
			'<figure class="wall-item%1$s" data-wall-item data-final="%2$s" style="transform:%3$s">',
			$big ? ' is-big' : '',
			esc_attr( $final ),
			esc_attr( $start )
		);

		echo '<div class="wall-photo">';
		// 元の縦横比のまま渡し、枠に合わせる切り抜きはCSSに任せる。
		// 正方形に焼いたものを4:3の枠に入れると、顔の位置の指定が効かなくなる。
		winwin_thumbnail(
			$photo->ID,
			'large',
			array(
				'alt'   => get_the_title( $photo ),
				'style' => $image_style,
			)
		);
		echo '</div>';

		if ( $tape ) {
			printf(
				'<span class="wall-tape" aria-hidden="true">%s</span>',
				winwin_paw_mark() // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 自前で組み立てたSVG.
			);
		}
		if ( $caption ) {
			printf( '<figcaption class="wall-name">%s</figcaption>', esc_html( $caption ) );
		}

		echo '</figure>';
	}
	echo '</div>';
}

/* -------------------------------------------------------------------------
 * 足あと
 * PCは本文の裏をわんちゃんが歩き回る（見え隠れする）。
 * SPは画面が細く文章が全幅なので、セクションの切れ目だけを歩かせる。
 * 実際の座標計算は assets/js/main.js 側で、実寸を測ってから敷く。
 * ---------------------------------------------------------------------- */

/**
 * PC用の散歩ルートの層。
 *
 * ルートは「どの要素の、どのへんを、横何%で通るか」の通過点で指定する。
 * 文章ブロックの上は通らないように通過点を置いてある。
 *
 * @param array $route 通過点の並び.
 */
function winwin_paw_journey( array $route ): void {
	printf(
		'<div class="paw-journey" data-paw-route="%s" aria-hidden="true"></div>',
		esc_attr( (string) wp_json_encode( $route ) )
	);
}

/**
 * SP用の「切れ目の通り道」。
 *
 * @param int $height 帯の高さ.
 * @param int $prints 歩数.
 */
function winwin_paw_trail_block( int $height = 96, int $prints = 10 ): void {
	printf(
		'<div class="paw-trail" data-prints="%1$d" style="height:%2$dpx" aria-hidden="true"></div>',
		$prints,
		$height
	);
}

/**
 * 添付画像を出す。無ければ何も出さない（「画像がありません」の枠を作らない）。
 *
 * @param int    $post_id 投稿ID.
 * @param string $size    サイズ.
 * @param array  $attr    属性.
 */
function winwin_thumbnail( int $post_id, string $size = 'large', array $attr = array() ): void {
	if ( ! has_post_thumbnail( $post_id ) ) {
		return;
	}
	echo wp_get_attachment_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- WordPressが整形して返す.
		get_post_thumbnail_id( $post_id ),
		$size,
		false,
		wp_parse_args( $attr, array( 'loading' => 'lazy', 'decoding' => 'async' ) )
	);
}
