<?php
/**
 * 管理画面の入力欄
 *
 * 項目の定義を1か所（winwin_meta_fields）にまとめ、
 * 入力欄の描画・保存・一覧の列を、その定義から自動で作る。
 * 項目を増やすときは定義に1行足すだけで、他のファイルは触らない。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

/**
 * 投稿タイプごとの入力項目。
 *
 * type: text（1行）／textarea（複数行）／date（日付）／select（選ぶ）／checkbox（入／切）
 *
 * @return array<string, array<string, array>>
 */
function winwin_meta_fields(): array {
	return array(
		'winwin_price'  => array(
			'_winwin_shampoo' => array(
				'label'  => 'シャンプーコース',
				'type'   => 'text',
				'hint'   => '例: ¥3,000〜　設定がない犬種は空のままにしてください（表では「—」と出ます）',
				'column' => 'シャンプー',
			),
			'_winwin_cut'     => array(
				'label'  => 'カットコース',
				'type'   => 'text',
				'hint'   => '例: ¥4,000〜',
				'column' => 'カット',
			),
		),
		'winwin_option' => array(
			'_winwin_brand' => array(
				'label'  => '使っているブランド（任意）',
				'type'   => 'text',
				'hint'   => '例: BIOSHISU　／　ZOIC　　メニュー名の上に小さく出ます',
				'column' => 'ブランド',
			),
			'_winwin_price' => array(
				'label'  => '料金',
				'type'   => 'text',
				'hint'   => '例: ¥2,000　／　¥500〜',
				'column' => '料金',
			),
			'_winwin_group' => array(
				'label'   => '区分',
				'type'    => 'select',
				'options' => array(
					'spa'  => 'スパ系',
					'care' => 'ケア系',
				),
				'column'  => '区分',
			),
		),
		'winwin_staff'  => array(
			'_winwin_qualification' => array(
				'label' => '資格',
				'type'  => 'text',
			),
			'_winwin_dog'           => array(
				'label' => '愛犬',
				'type'  => 'text',
				'hint'  => '飼っている子のお名前と犬種',
			),
			'_winwin_message'       => array(
				'label' => 'わんちゃんへの一言',
				'type'  => 'textarea',
			),
			'_winwin_personal'      => array(
				'label' => '休日の過ごし方・好きなもの',
				'type'  => 'textarea',
			),
		),
		'winwin_smile'  => array(
			'_winwin_caption' => array(
				'label'  => '写真に添える札（任意）',
				'type'   => 'text',
				'hint'   => '例: 看板犬 エミカ　／　空にすると札は出ません',
				'column' => '札',
			),
			'_winwin_big'     => array(
				'label'  => '大きく貼る',
				'type'   => 'checkbox',
				'hint'   => '壁の「顔」になる1枚。2枚分の大きさで貼ります',
				'column' => '大',
			),
			'_winwin_tape'    => array(
				'label' => '金のテープを貼る',
				'type'  => 'checkbox',
				'hint'  => '3枚に1枚くらいが目安です。全部に貼るとうるさくなります',
			),
			'_winwin_pos'     => array(
				'label' => '見せたい位置（任意）',
				'type'  => 'text',
				'hint'  => '顔が切れるときだけ。例: 50% 18%（左からの%、上からの%）',
			),
			'_winwin_zoom'    => array(
				'label' => '拡大率（任意）',
				'type'  => 'text',
				'hint'  => '例: 1.2　空欄なら等倍',
			),
		),
		'winwin_closed' => array(
			'_winwin_date' => array(
				'label'    => 'お休みの日',
				'type'     => 'date',
				'column'   => '日付',
				'required' => true,
			),
			'_winwin_note' => array(
				'label'  => '一言（任意）',
				'type'   => 'text',
				'hint'   => '例: 研修のため',
				'column' => '一言',
			),
		),
	);
}

/**
 * メタを登録しておく（権限の判定と REST の扱いを WordPress に任せるため）。
 */
function winwin_register_meta(): void {
	foreach ( winwin_meta_fields() as $post_type => $fields ) {
		foreach ( $fields as $key => $field ) {
			register_post_meta(
				$post_type,
				$key,
				array(
					'type'              => 'string',
					'single'            => true,
					'default'           => '',
					'show_in_rest'      => true,
					'sanitize_callback' => 'sanitize_text_field',
					'auth_callback'     => static fn() => current_user_can( 'edit_posts' ),
				)
			);
		}
	}
}
add_action( 'init', 'winwin_register_meta' );

/**
 * 入力欄の箱を出す。
 */
function winwin_add_meta_boxes(): void {
	foreach ( array_keys( winwin_meta_fields() ) as $post_type ) {
		add_meta_box(
			'winwin-fields',
			'この項目を入力してください',
			'winwin_render_meta_box',
			$post_type,
			'normal',
			'high'
		);
	}
}
add_action( 'add_meta_boxes', 'winwin_add_meta_boxes' );

/**
 * 入力欄を描く。
 *
 * @param WP_Post $post 編集中の投稿.
 */
function winwin_render_meta_box( WP_Post $post ): void {
	$fields = winwin_meta_fields()[ $post->post_type ] ?? array();
	if ( ! $fields ) {
		return;
	}
	wp_nonce_field( 'winwin_save_meta', 'winwin_meta_nonce' );

	echo '<div class="winwin-fields">';
	foreach ( $fields as $key => $field ) {
		$value = (string) get_post_meta( $post->ID, $key, true );
		$id    = 'winwin-' . ltrim( $key, '_' );

		echo '<p style="margin:0 0 1.2em">';
		printf(
			'<label for="%1$s" style="display:block;font-weight:600;margin-bottom:.3em">%2$s</label>',
			esc_attr( $id ),
			esc_html( $field['label'] )
		);

		switch ( $field['type'] ) {
			case 'textarea':
				printf(
					'<textarea id="%1$s" name="%2$s" rows="4" class="widefat">%3$s</textarea>',
					esc_attr( $id ),
					esc_attr( $key ),
					esc_textarea( $value )
				);
				break;

			case 'select':
				printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $key ) );
				foreach ( $field['options'] as $opt_value => $opt_label ) {
					printf(
						'<option value="%1$s"%2$s>%3$s</option>',
						esc_attr( $opt_value ),
						selected( $value, $opt_value, false ),
						esc_html( $opt_label )
					);
				}
				echo '</select>';
				break;

			case 'date':
				printf(
					'<input type="date" id="%1$s" name="%2$s" value="%3$s">',
					esc_attr( $id ),
					esc_attr( $key ),
					esc_attr( $value )
				);
				break;

			case 'checkbox':
				// 値が来なかった＝外された、を区別するための控え.
				printf( '<input type="hidden" name="%s" value="">', esc_attr( $key ) );
				printf(
					'<label><input type="checkbox" id="%1$s" name="%2$s" value="1"%3$s> する</label>',
					esc_attr( $id ),
					esc_attr( $key ),
					checked( $value, '1', false )
				);
				break;

			default:
				printf(
					'<input type="text" id="%1$s" name="%2$s" value="%3$s" class="widefat">',
					esc_attr( $id ),
					esc_attr( $key ),
					esc_attr( $value )
				);
		}

		if ( ! empty( $field['hint'] ) ) {
			printf(
				'<span class="description" style="display:block;margin-top:.3em">%s</span>',
				esc_html( $field['hint'] )
			);
		}
		echo '</p>';
	}
	echo '</div>';
}

/**
 * 保存する。
 *
 * @param int $post_id 投稿ID.
 */
function winwin_save_meta( int $post_id ): void {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! isset( $_POST['winwin_meta_nonce'] )
		|| ! wp_verify_nonce( sanitize_key( wp_unslash( $_POST['winwin_meta_nonce'] ) ), 'winwin_save_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$post_type = get_post_type( $post_id );
	$fields    = winwin_meta_fields()[ $post_type ] ?? array();

	foreach ( $fields as $key => $field ) {
		if ( ! isset( $_POST[ $key ] ) ) {
			continue;
		}
		$raw = wp_unslash( $_POST[ $key ] ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- 直後に型ごとに整えている.

		switch ( $field['type'] ) {
			case 'textarea':
				$value = sanitize_textarea_field( $raw );
				break;
			case 'select':
				$value = array_key_exists( $raw, $field['options'] ) ? $raw : array_key_first( $field['options'] );
				break;
			case 'date':
				// YYYY-MM-DD 以外は受け取らない。
				$value = preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $raw ) ? $raw : '';
				break;
			case 'checkbox':
				$value = '1' === $raw ? '1' : '';
				break;
			default:
				$value = sanitize_text_field( $raw );
		}

		if ( '' === $value ) {
			delete_post_meta( $post_id, $key );
		} else {
			update_post_meta( $post_id, $key, $value );
		}
	}
}
add_action( 'save_post', 'winwin_save_meta' );

/* -------------------------------------------------------------------------
 * 一覧の列
 * 入力した値が一覧でそのまま見えないと、店の方が「入っているか」を確かめられない。
 * ---------------------------------------------------------------------- */

/**
 * 列の見出しを足す。
 */
function winwin_admin_columns(): void {
	foreach ( winwin_meta_fields() as $post_type => $fields ) {
		add_filter(
			"manage_{$post_type}_posts_columns",
			static function ( array $columns ) use ( $fields ): array {
				$date = $columns['date'] ?? null;
				unset( $columns['date'] );
				foreach ( $fields as $key => $field ) {
					if ( ! empty( $field['column'] ) ) {
						$columns[ $key ] = $field['column'];
					}
				}
				if ( $date ) {
					$columns['date'] = $date;
				}
				return $columns;
			}
		);

		add_action(
			"manage_{$post_type}_posts_custom_column",
			static function ( string $column, int $post_id ) use ( $fields ): void {
				if ( ! isset( $fields[ $column ] ) ) {
					return;
				}
				$value = (string) get_post_meta( $post_id, $column, true );
				if ( 'select' === $fields[ $column ]['type'] ) {
					$value = $fields[ $column ]['options'][ $value ] ?? '';
				} elseif ( 'checkbox' === $fields[ $column ]['type'] ) {
					$value = '1' === $value ? '○' : '';
				}
				echo $value ? esc_html( $value ) : '<span style="color:#a7aaad">—</span>';
			},
			10,
			2
		);
	}
}
add_action( 'admin_init', 'winwin_admin_columns' );
