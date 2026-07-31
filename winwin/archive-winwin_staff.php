<?php
/**
 * スタッフ紹介
 *
 * 実際の自己紹介が入るまでは「準備中」と出す。ダミーの文章は置かない。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section">
	<?php winwin_section_title( 'STAFF' ); ?>
	<h1 class="lead">スタッフ紹介</h1>
	<p class="muted lead-note">わんちゃんをお預かりしているスタッフです。</p>

	<?php if ( have_posts() ) : ?>
		<div class="staff-list">
			<?php
			while ( have_posts() ) :
				the_post();
				$winwin_fields = array(
					'資格'   => (string) get_post_meta( get_the_ID(), '_winwin_qualification', true ),
					'愛犬'   => (string) get_post_meta( get_the_ID(), '_winwin_dog', true ),
					'一言'   => (string) get_post_meta( get_the_ID(), '_winwin_message', true ),
					'休日は' => (string) get_post_meta( get_the_ID(), '_winwin_personal', true ),
				);
				$winwin_filled = array_filter( $winwin_fields );
				?>
				<article class="staff-item">
					<?php if ( has_post_thumbnail() ) : ?>
						<div class="staff-photo"><?php winwin_thumbnail( get_the_ID(), 'winwin-square', array( 'alt' => get_the_title() ) ); ?></div>
					<?php endif; ?>
					<div class="staff-text">
						<h2><?php the_title(); ?></h2>
						<?php if ( $winwin_filled ) : ?>
							<dl class="staff-dl">
								<?php foreach ( $winwin_filled as $winwin_label => $winwin_value ) : ?>
									<div><dt><?php echo esc_html( $winwin_label ); ?></dt><dd><?php echo esc_html( $winwin_value ); ?></dd></div>
								<?php endforeach; ?>
							</dl>
						<?php else : ?>
							<p class="muted small">自己紹介は準備中です。</p>
						<?php endif; ?>
					</div>
				</article>
			<?php endwhile; ?>
		</div>
	<?php else : ?>
		<p class="muted">スタッフ紹介は準備中です。</p>
	<?php endif; ?>
</section>

<?php
get_footer();
