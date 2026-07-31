<?php
/**
 * トップの大きな写真
 *
 * 管理画面「トップ写真」に登録された枚数ぶんを重ね、
 * 4秒静止 → 1.4秒かけて溶けるように入れ替える（黒や白を経由しない）。
 * 動きの制御は assets/js/main.js 側。
 *
 * パソコン（768px〜）は案「02 黄金の帯を切る」。全幅の紙の帯をやめ、
 * 文字を置く左側だけを縦のカーテンで洗う。下端は次のセクションの紙色へ溶かし、
 * 右下に「まだ下がある」ことを伝える足あとの合図を置く。
 * カーテン・継ぎ目・合図はいずれも飾りなので aria-hidden。
 * スマホは現行のまま（全幅の帯とコピーが一体）。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

$winwin_slides = winwin_get_items( 'winwin_hero' );
$winwin_copy   = winwin_store( 'hero_copy' );
?>
<section class="hero" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
	<?php if ( $winwin_slides ) : ?>
		<div class="hero-stage" data-hero-stage>
			<?php foreach ( $winwin_slides as $i => $winwin_slide ) : ?>
				<div class="hero-slide<?php echo 0 === $i ? ' is-current' : ''; ?>">
					<?php
					winwin_thumbnail(
						$winwin_slide->ID,
						'winwin-hero',
						array(
							'class'    => 'hero-image',
							'loading'  => 0 === $i ? 'eager' : 'lazy',
							'fetchpriority' => 0 === $i ? 'high' : 'auto',
							'alt'      => 0 === $i ? get_the_title( $winwin_slide ) : '',
						)
					);
					?>
				</div>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>

	<div class="hero-scrim" aria-hidden="true"></div>
	<div class="hero-curtain" aria-hidden="true"></div>
	<div class="hero-seam" aria-hidden="true"></div>

	<div class="hero-copy-area">
		<p class="en-label hero-en">DOG SALON WIN-WIN</p>
		<h1 class="hero-copy">
			<?php
			// 登録された改行は、そのまま看板の行替えにする（パソコンでも2行のまま）。
			// 各行の中は読点で束ね、文節の途中では折り返させない。
			$winwin_lines = array_values(
				array_filter(
					array_map( 'trim', preg_split( '/\R/', $winwin_copy ) ),
					static function ( $winwin_line ) {
						return '' !== $winwin_line;
					}
				)
			);
			foreach ( $winwin_lines as $winwin_i => $winwin_line ) {
				if ( $winwin_i > 0 ) {
					echo '<br>';
				}
				foreach ( preg_split( '/(?<=、)/u', $winwin_line, -1, PREG_SPLIT_NO_EMPTY ) as $winwin_chunk ) {
					printf( '<span class="hero-line">%s</span>', esc_html( $winwin_chunk ) );
				}
			}
			?>
		</h1>
	</div>

	<div class="hero-cue" aria-hidden="true">
		<?php echo winwin_paw_mark( 'hero-cue-paw' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- 自前で組み立てた固定のSVG. ?>
		<i></i>
	</div>
</section>
