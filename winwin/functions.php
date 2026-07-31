<?php
/**
 * winwin テーマ 読み込み口
 *
 * 役割ごとにファイルを分け、このファイルは「何を読むか」だけを持つ。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

define( 'WINWIN_VERSION', '1.0.0' );
define( 'WINWIN_DIR', get_template_directory() );
define( 'WINWIN_URI', get_template_directory_uri() );

require WINWIN_DIR . '/inc/setup.php';        // テーマサポート・メニュー・画像サイズ
require WINWIN_DIR . '/inc/enqueue.php';      // CSS / JS / フォントの読み込み
require WINWIN_DIR . '/inc/post-types.php';   // 料金・スタッフ・笑顔の壁・休業日・ヒーロー
require WINWIN_DIR . '/inc/meta-boxes.php';   // 上記の入力欄（管理画面）
require WINWIN_DIR . '/inc/customizer.php';   // 店舗情報（住所・電話・LINE など）
require WINWIN_DIR . '/inc/template-tags.php'; // テンプレートから呼ぶ小さな部品
require WINWIN_DIR . '/inc/admin-ux.php';     // 店の方が迷わないための管理画面の調整
