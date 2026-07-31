<?php
/**
 * 受け皿のテンプレート（お知らせ一覧・検索結果・その他）
 *
 * テンプレート階層の最後に呼ばれる。専用のテンプレートが無い表示は必ずここに来るので、
 * どの経路で来ても形が崩れないようにしておく。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section section-narrow">
	<?php winwin_section_title( is_search() ? 'SEARCH' : 'NEWS' ); ?>
	<h1 class="lead">
		<?php
		if ( is_search() ) {
			printf( '「%s」の検索結果', esc_html( get_search_query() ) );
		} elseif ( is_archive() ) {
			echo esc_html( wp_strip_all_tags( get_the_archive_title() ) );
		} else {
			echo 'お知らせ';
		}
		?>
	</h1>

	<?php if ( have_posts() ) : ?>
		<ul class="news-list">
			<?php
			while ( have_posts() ) :
				the_post();
				?>
				<li class="news-item">
					<p class="news-date num"><?php echo esc_html( get_the_date( 'Y/n/j' ) ); ?></p>
					<p class="news-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></p>
					<p class="news-body"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
				</li>
			<?php endwhile; ?>
		</ul>

		<?php
		the_posts_pagination(
			array(
				'mid_size'  => 1,
				'prev_text' => '前へ',
				'next_text' => '次へ',
			)
		);
		?>
	<?php else : ?>
		<p class="muted">記事が見つかりませんでした。</p>
	<?php endif; ?>
</section>

<?php
get_footer();
