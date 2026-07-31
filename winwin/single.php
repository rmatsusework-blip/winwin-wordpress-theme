<?php
/**
 * お知らせ 1件
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section section-narrow">
	<?php winwin_section_title( 'NEWS' ); ?>
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<article <?php post_class( 'single-article' ); ?>>
			<p class="news-date num"><?php echo esc_html( get_the_date( 'Y年n月j日' ) ); ?></p>
			<h1 class="lead"><?php the_title(); ?></h1>
			<?php if ( has_post_thumbnail() ) : ?>
				<div class="single-photo"><?php winwin_thumbnail( get_the_ID(), 'large' ); ?></div>
			<?php endif; ?>
			<div class="prose"><?php the_content(); ?></div>
		</article>
	<?php endwhile; ?>

	<p class="btn-row center">
		<?php winwin_button( home_url( '/' ), 'ホームへもどる', 'line' ); ?>
	</p>
</section>

<?php
get_footer();
