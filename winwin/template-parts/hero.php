<?php
/**
 * トップの大きな写真
 *
 * 管理画面「トップ写真」に登録された枚数ぶんを重ね、
 * 4秒静止 → 1.4秒かけて溶けるように入れ替える（黒や白を経由しない）。
 * 動きの制御は assets/js/main.js 側。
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

	<div class="hero-copy-area">
		<p class="en-label hero-en">DOG SALON WIN-WIN</p>
		<h1 class="hero-copy">
			<?php
			// 改行を意味の切れ目として扱い、文節の途中では折り返さない。
			foreach ( preg_split( '/\R/', $winwin_copy ) as $winwin_line ) {
				$winwin_line = trim( $winwin_line );
				if ( '' === $winwin_line ) {
					continue;
				}
				printf( '<span class="hero-line">%s</span>', esc_html( $winwin_line ) );
			}
			?>
		</h1>
	</div>
</section>
