<?php
/**
 * 固定ページ（テンプレートを割り当てていないもの）
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section section-narrow">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'single-article' ); ?>>
			<h1 class="lead"><?php the_title(); ?></h1>
			<div class="prose"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>
</section>

<?php
get_footer();
