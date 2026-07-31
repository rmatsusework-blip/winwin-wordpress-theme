<?php
/**
 * ホーム
 *
 * 3秒で店の空気が伝わる玄関。
 * ヒーロー → 受付状況 → お知らせ／休業日 → お店について → 笑顔の壁 → アクセス。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

get_header();

/*
 * PCの散歩ルート。
 * ヒーローを出て左の余白を下り、切れ目で右へ横断して外観写真の裏へ。
 * 壁の写真の裏を抜けて、最後はアクセスの色面へ入っていく。
 */
winwin_paw_journey(
	array(
		array( 'sel' => '.hero', 'edge' => 'bottom', 'dy' => 30, 'x' => 10 ),
		array( 'sel' => '[aria-label="お知らせ"]', 'edge' => 'bottom', 'dy' => -20, 'x' => 3 ),
		array( 'sel' => '#about', 'edge' => 'top', 'dy' => 40, 'x' => 70 ),
		array( 'sel' => '#about', 'edge' => 'middle', 'dy' => 0, 'x' => 82 ),
		array( 'sel' => '#wall', 'edge' => 'top', 'dy' => -60, 'x' => 18 ),
		array( 'sel' => '#wall', 'edge' => 'middle', 'dy' => 0, 'x' => 55 ),
		array( 'sel' => '#access', 'edge' => 'top', 'dy' => -30, 'x' => 72 ),
	)
);

get_template_part( 'template-parts/hero' );

$winwin_news        = get_posts( array( 'posts_per_page' => 3 ) );
$winwin_closed_days = winwin_closed_days( 8 );
$winwin_booking     = winwin_store( 'booking_note' );
?>

<?php if ( $winwin_booking ) : ?>
	<section class="section section-tight" aria-label="ご予約について">
		<div class="notice-card">
			<span class="notice-icon"><?php echo winwin_paw_mark(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<p>
				<?php echo esc_html( $winwin_booking ); ?>
				<span class="muted">いつも通ってくださっているわんちゃんのご予約は、LINE・お電話で承っています。</span>
			</p>
		</div>
	</section>
<?php endif; ?>

<section class="section" aria-label="お知らせ">
	<?php winwin_section_title( 'NEWS' ); ?>
	<div class="news-grid">
		<div>
			<?php if ( $winwin_news ) : ?>
				<ul class="news-list">
					<?php foreach ( $winwin_news as $winwin_post ) : ?>
						<li class="news-item">
							<p class="news-date num"><?php echo esc_html( get_the_date( 'Y/n/j', $winwin_post ) ); ?></p>
							<p class="news-title">
								<a href="<?php echo esc_url( get_permalink( $winwin_post ) ); ?>"><?php echo esc_html( get_the_title( $winwin_post ) ); ?></a>
							</p>
							<p class="news-body"><?php echo esc_html( wp_strip_all_tags( get_the_excerpt( $winwin_post ) ) ); ?></p>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php else : ?>
				<p class="muted">現在、新しいお知らせはありません。</p>
			<?php endif; ?>
		</div>

		<div class="closed-panel">
			<h2 class="closed-title">お休みの予定</h2>
			<?php if ( $winwin_closed_days ) : ?>
				<ul class="closed-list">
					<?php foreach ( $winwin_closed_days as $winwin_day ) : ?>
						<li class="closed-chip num">
							<?php echo esc_html( winwin_format_day( $winwin_day['date'] ) ); ?><?php echo $winwin_day['note'] ? esc_html( '・' . $winwin_day['note'] ) : ''; ?>
						</li>
					<?php endforeach; ?>
				</ul>
				<p class="closed-note muted">不定休です。お休みが決まりしだい、ここに出しています。</p>
			<?php else : ?>
				<p class="muted">当面のお休みの予定はありません。</p>
			<?php endif; ?>
		</div>
	</div>
</section>

<section class="section" id="about">
	<?php winwin_section_title( 'ABOUT' ); ?>
	<div class="about-grid">
		<div>
			<h2 class="lead">2016年から、住吉区の<br class="sp-only">小さなドッグサロン。</h2>
			<div class="prose">
				<p>Dog Salon Win-Winは、2016年4月、大阪市住吉区にopenしたドッグサロンです。家族同様のわんちゃんを安心して預けていただけるよう、スタッフが愛情たっぷりで接しています。</p>
				<p>恐がりなわんちゃんも大丈夫。まずは「サロン慣れ」からゆっくり始めましょう。また会える日を、スタッフみんなで楽しみにしています。</p>
			</div>
			<p class="btn-row">
				<?php
				winwin_button( home_url( '/menu/' ), '料金・メニューを見る', 'line' );
				winwin_button( home_url( '/staff/' ), 'スタッフ紹介', 'quiet' );
				?>
			</p>
		</div>
		<div class="about-photo">
			<img src="<?php echo esc_url( WINWIN_URI . '/assets/images/front.jpg' ); ?>"
				alt="ミントグリーンのドアの店構え" width="1200" height="817" loading="lazy" decoding="async">
		</div>
	</div>
</section>

<?php winwin_paw_trail_block( 96, 10 ); ?>

<section class="section" id="wall">
	<?php winwin_section_title( 'SMILE WALL' ); ?>
	<h2 class="lead">みんなの笑顔</h2>
	<p class="muted lead-note">winwinで仕上がった、通ってくれているわんちゃんたち。</p>
	<?php
	// 7枚＝PC5列で「大きく貼った1枚＋小6枚」がちょうど2行に収まる。全部は/gallery/で。
	winwin_smile_wall( winwin_get_items( 'winwin_smile', 7 ) );
	?>
	<p class="btn-row center">
		<?php winwin_button( get_post_type_archive_link( 'winwin_smile' ), 'みんなの笑顔をもっと見る', 'fill' ); ?>
	</p>
</section>

<section class="section section-warm" id="access">
	<?php winwin_section_title( 'ACCESS' ); ?>
	<div class="access-grid">
		<div>
			<h2 class="lead"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></h2>
			<dl class="store-dl">
				<div><dt>住所</dt><dd><?php echo esc_html( winwin_store( 'address' ) ); ?></dd></div>
				<div><dt>電話</dt><dd><a class="num" href="tel:<?php echo esc_attr( winwin_store( 'tel' ) ); ?>"><?php echo esc_html( winwin_store( 'tel' ) ); ?></a></dd></div>
				<div><dt>営業時間</dt><dd class="num"><?php echo esc_html( winwin_store( 'hours' ) ); ?></dd></div>
				<div><dt>定休日</dt><dd><?php echo esc_html( winwin_store( 'holidays' ) ); ?></dd></div>
			</dl>

			<?php if ( $winwin_closed_days ) : ?>
				<div class="closed-inline">
					<p class="closed-inline-title">直近のお休み</p>
					<ul class="closed-list">
						<?php foreach ( $winwin_closed_days as $winwin_day ) : ?>
							<li class="closed-chip num"><?php echo esc_html( winwin_format_day( $winwin_day['date'] ) ); ?><?php echo $winwin_day['note'] ? esc_html( '・' . $winwin_day['note'] ) : ''; ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<p class="btn-row">
				<?php
				if ( winwin_store( 'line_url' ) ) {
					winwin_button( winwin_store( 'line_url' ), 'LINEでご予約', 'fill', true );
				}
				winwin_button( winwin_store( 'instagram' ), 'Instagram', 'line', true );
				?>
			</p>
		</div>

		<div class="map-frame">
			<iframe
				src="<?php echo esc_url( 'https://www.google.com/maps?q=' . rawurlencode( winwin_store( 'address' ) . ' ' . get_bloginfo( 'name' ) ) . '&output=embed' ); ?>"
				title="<?php echo esc_attr( get_bloginfo( 'name' ) . ' の地図' ); ?>"
				loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
		</div>
	</div>
</section>

<?php
get_footer();
