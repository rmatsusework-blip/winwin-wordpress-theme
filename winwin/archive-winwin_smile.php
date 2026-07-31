<?php
/**
 * みんなの笑顔（笑顔の壁の全部）
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

get_header();

// 壁のグリッドを大きくジグザグに横断する。足あとは写真の裏に隠れ、隙間から見え隠れする。
winwin_paw_journey(
	array(
		array( 'sel' => '.smile-wall', 'edge' => 'top', 'dy' => -20, 'x' => 8 ),
		array( 'sel' => '.smile-wall', 'edge' => 'top', 'dyFrac' => 0.18, 'x' => 78 ),
		array( 'sel' => '.smile-wall', 'edge' => 'top', 'dyFrac' => 0.38, 'x' => 15 ),
		array( 'sel' => '.smile-wall', 'edge' => 'top', 'dyFrac' => 0.58, 'x' => 82 ),
		array( 'sel' => '.smile-wall', 'edge' => 'top', 'dyFrac' => 0.78, 'x' => 20 ),
		array( 'sel' => '.smile-wall', 'edge' => 'bottom', 'dy' => 10, 'x' => 55 ),
	)
);
?>

<section class="section" id="wall">
	<?php winwin_section_title( 'SMILE WALL' ); ?>
	<h1 class="lead">みんなの笑顔</h1>
	<p class="muted lead-note">winwinで仕上がった、通ってくれているわんちゃんたち。季節の手作りブースでの記念撮影も。</p>

	<?php
	$winwin_photos = array();
	while ( have_posts() ) {
		the_post();
		$winwin_photos[] = get_post();
	}
	winwin_smile_wall( $winwin_photos );
	?>

	<p class="en-label wall-since">— since 2016, ずっと。</p>

	<p class="btn-row center">
		<?php winwin_button( home_url( '/' ), 'ホームへもどる', 'line' ); ?>
	</p>
</section>

<?php
get_footer();
