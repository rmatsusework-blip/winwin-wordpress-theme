<?php
/**
 * 店舗情報（住所・電話・営業時間・LINE など）
 *
 * 何度も出るうえ、変わったときに全ページ直したくない情報なので
 * カスタマイザーに1か所だけ置き、テンプレートからは winwin_store() で読む。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

/**
 * 店舗情報の項目と初期値。
 *
 * @return array<string, array>
 */
function winwin_store_fields(): array {
	return array(
		'address'      => array(
			'label'   => '住所',
			'default' => '大阪府大阪市住吉区南住吉1-15-15',
		),
		'tel'          => array(
			'label'   => '電話番号',
			'default' => '06-6115-6185',
		),
		'hours'        => array(
			'label'   => '営業時間',
			'default' => '10:00〜19:00',
		),
		'holidays'     => array(
			'label'   => '定休日',
			'default' => '不定休',
		),
		'line_url'     => array(
			'label'   => 'LINE公式アカウントのURL',
			'default' => 'https://line.me/R/ti/p/Y9Z5R1XyH4',
			'type'    => 'url',
		),
		'instagram'    => array(
			'label'   => 'InstagramのURL',
			'default' => 'https://www.instagram.com/dog_win_win/',
			'type'    => 'url',
		),
		'registration' => array(
			'label'   => '動物取扱業の登録番号',
			'default' => '第一種動物取扱業登録番号 1060030B',
		),
		'booking_note' => array(
			'label'   => '受付状況のお知らせ',
			'default' => '現在、新規のご予約受付は一時お休みしています。',
			'type'    => 'textarea',
		),
		'hero_copy'    => array(
			'label'   => 'トップ写真の上の一行',
			'default' => "わんちゃんも、飼い主さんも、\nうれしいサロン。",
			'type'    => 'textarea',
		),
	);
}

/**
 * 店舗情報を1つ読む。
 *
 * @param string $key 項目名.
 * @return string
 */
function winwin_store( string $key ): string {
	$fields = winwin_store_fields();
	if ( ! isset( $fields[ $key ] ) ) {
		return '';
	}
	return (string) get_theme_mod( 'winwin_' . $key, $fields[ $key ]['default'] );
}

/**
 * カスタマイザーに項目を並べる。
 *
 * @param WP_Customize_Manager $wp_customize カスタマイザー.
 */
function winwin_customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'winwin_store',
		array(
			'title'       => 'お店の情報',
			'priority'    => 25,
			'description' => 'サイト全体（ヘッダー・フッター・アクセス）に反映されます。',
		)
	);

	foreach ( winwin_store_fields() as $key => $field ) {
		$type = $field['type'] ?? 'text';

		$wp_customize->add_setting(
			'winwin_' . $key,
			array(
				'default'           => $field['default'],
				'sanitize_callback' => 'url' === $type ? 'esc_url_raw' : ( 'textarea' === $type ? 'sanitize_textarea_field' : 'sanitize_text_field' ),
				'transport'         => 'refresh',
			)
		);

		$wp_customize->add_control(
			'winwin_' . $key,
			array(
				'label'   => $field['label'],
				'section' => 'winwin_store',
				'type'    => 'textarea' === $type ? 'textarea' : ( 'url' === $type ? 'url' : 'text' ),
			)
		);
	}
}
add_action( 'customize_register', 'winwin_customize_register' );
