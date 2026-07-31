<?php
/**
 * ページが見つからないとき
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section section-narrow error-404">
	<?php echo winwin_paw_trail( 'error-paw' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<h1 class="lead">ページが見つかりませんでした</h1>
	<p class="muted">お探しのページは、引っ越したか、なくなったようです。</p>
	<p class="btn-row center">
		<?php
		winwin_button( home_url( '/' ), 'ホームへもどる', 'fill' );
		winwin_button( home_url( '/menu/' ), '料金・メニュー', 'line' );
		?>
	</p>
</section>

<?php
get_footer();
