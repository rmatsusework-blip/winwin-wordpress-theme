<?php
/**
 * みんなの笑顔（笑顔の壁の全部）
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section">
	<?php winwin_section_title( 'SMILE WALL' ); ?>
	<h1 class="lead">みんなの笑顔</h1>
	<p class="muted lead-note">winwinに通ってくれている、わんちゃんたちの写真です。</p>

	<?php if ( have_posts() ) : ?>
		<ul class="smile-wall smile-wall-full">
			<?php
			$winwin_index = 0;
			while ( have_posts() ) :
				the_post();
				// 5枚おきに大きい枠を差し込み、同じ大きさの升目が続く単調さを避ける。
				$winwin_large = 0 === $winwin_index % 6;
				?>
				<li class="smile-cell<?php echo $winwin_large ? ' smile-cell-large' : ''; ?>">
					<?php winwin_thumbnail( get_the_ID(), 'winwin-square', array( 'alt' => get_the_title() ) ); ?>
					<?php if ( get_the_title() ) : ?>
						<span class="smile-name"><?php the_title(); ?></span>
					<?php endif; ?>
				</li>
				<?php
				++$winwin_index;
			endwhile;
			?>
		</ul>
	<?php else : ?>
		<p class="muted">写真は準備中です。</p>
	<?php endif; ?>

	<p class="btn-row center">
		<?php winwin_button( home_url( '/' ), 'ホームへもどる', 'line' ); ?>
	</p>
</section>

<?php
get_footer();
