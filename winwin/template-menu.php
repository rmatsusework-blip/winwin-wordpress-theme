<?php
/**
 * Template Name: 料金・メニュー
 *
 * 固定ページに割り当てて使う。犬種別の料金表・割引・スパ・ケアを1枚に収める、
 * じっくり調べるための実用ページ。
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;

get_header();

/*
 * 料金の色面の中では見えないので、色面の下端（紙に溶ける帯）から現れて、
 * スパの左右の余白を、記事の切れ目で渡りながら下っていく。
 */
winwin_paw_journey(
	array(
		array( 'sel' => '#menu', 'edge' => 'bottom', 'dy' => -50, 'x' => 72 ),
		array( 'sel' => '#spa .spa-item:nth-child(1)', 'edge' => 'top', 'dy' => -30, 'x' => 13 ),
		array( 'sel' => '#spa .spa-item:nth-child(1)', 'edge' => 'bottom', 'dy' => 0, 'x' => 14 ),
		array( 'sel' => '#spa .spa-item:nth-child(2)', 'edge' => 'top', 'dy' => -10, 'x' => 85 ),
		array( 'sel' => '#spa .spa-item:nth-child(2)', 'edge' => 'bottom', 'dy' => 0, 'x' => 86 ),
		array( 'sel' => '#spa .spa-item:nth-child(3)', 'edge' => 'top', 'dy' => -10, 'x' => 14 ),
		array( 'sel' => '#spa .spa-item:nth-child(3)', 'edge' => 'bottom', 'dy' => 0, 'x' => 13 ),
		array( 'sel' => '#spa .spa-item:nth-child(4)', 'edge' => 'top', 'dy' => -10, 'x' => 86 ),
		array( 'sel' => '#spa .spa-item:nth-child(4)', 'edge' => 'bottom', 'dy' => 0, 'x' => 85 ),
		array( 'sel' => '#spa .spa-item:nth-child(5)', 'edge' => 'top', 'dy' => -10, 'x' => 14 ),
		array( 'sel' => '#spa .spa-item:nth-child(5)', 'edge' => 'bottom', 'dy' => 20, 'x' => 8 ),
	)
);

$winwin_prices = winwin_get_items( 'winwin_price' );
$winwin_spa    = array();
$winwin_care   = array();
foreach ( winwin_get_items( 'winwin_option' ) as $winwin_option ) {
	if ( 'care' === get_post_meta( $winwin_option->ID, '_winwin_group', true ) ) {
		$winwin_care[] = $winwin_option;
	} else {
		$winwin_spa[] = $winwin_option;
	}
}

// 表は左右2列に割る。25行を1列で積むと縦に長すぎて、犬種を探すのに時間がかかる。
$winwin_half   = (int) ceil( count( $winwin_prices ) / 2 );
$winwin_column = array( array_slice( $winwin_prices, 0, $winwin_half ), array_slice( $winwin_prices, $winwin_half ) );
?>

<section class="section section-sage" id="menu">
	<?php winwin_section_title( 'MENU / PRICE' ); ?>
	<div class="menu-grid">
		<div>
			<h1 class="lead">犬種別 料金表</h1>

			<?php if ( winwin_store( 'booking_note' ) ) : ?>
				<p class="muted small mb-1"><?php echo esc_html( winwin_store( 'booking_note' ) ); ?></p>
			<?php endif; ?>

			<div class="course-notes muted small">
				<p>シャンプーコース: 爪切り・肛門・お腹・足裏バリカン・耳掃除・肛門腺絞り・足回り・顔カット</p>
				<p>カットコース: シャンプーコース＋全身カット（足回り・ボディ・顔カット）</p>
			</div>

			<?php if ( $winwin_prices ) : ?>
				<div class="price-tables">
					<?php foreach ( $winwin_column as $winwin_rows ) : ?>
						<?php if ( ! $winwin_rows ) { continue; } ?>
						<table class="price-table">
							<thead>
								<tr>
									<th scope="col" class="col-breed">犬種</th>
									<th scope="col" class="col-price">シャンプー</th>
									<th scope="col" class="col-price">カット</th>
								</tr>
							</thead>
							<tbody>
								<?php foreach ( $winwin_rows as $winwin_row ) : ?>
									<?php
									$winwin_shampoo = (string) get_post_meta( $winwin_row->ID, '_winwin_shampoo', true );
									$winwin_cut     = (string) get_post_meta( $winwin_row->ID, '_winwin_cut', true );
									?>
									<tr>
										<th scope="row" class="col-breed"><?php echo esc_html( get_the_title( $winwin_row ) ); ?></th>
										<td class="col-price num"><?php echo $winwin_shampoo ? esc_html( $winwin_shampoo ) : '—'; ?></td>
										<td class="col-price num"><?php echo $winwin_cut ? esc_html( $winwin_cut ) : '—'; ?></td>
									</tr>
								<?php endforeach; ?>
							</tbody>
						</table>
					<?php endforeach; ?>
				</div>
				<p class="muted small mt-1">※大きさや毛の状態により料金が変わる場合がございます。マナーパンツ販売 ¥100＋税。</p>
			<?php else : ?>
				<p class="muted">料金表は準備中です。</p>
			<?php endif; ?>

			<div class="discounts">
				<p class="discount-row"><span class="chip">65才以上 5%OFF</span><span class="muted">飼い主様が65才以上の方。身分証明書をご提示ください。</span></p>
				<p class="discount-row"><span class="chip">1ヶ月以内のご予約 5%OFF</span><span class="muted">前回の美容から1ヶ月以内にご予約いただいた場合。</span></p>
			</div>
		</div>

		<div class="menu-photo">
			<img src="<?php echo esc_url( WINWIN_URI . '/assets/images/shelf.jpg' ); ?>"
				alt="店内の棚に並ぶ犬の置物" width="900" height="1200" loading="lazy" decoding="async">
		</div>
	</div>
</section>

<?php winwin_paw_trail_block( 140, 11 ); ?>

<section class="section" id="spa">
	<?php winwin_section_title( 'SPA' ); ?>
	<div class="spa-wrap">
		<h2 class="lead center">スパメニュー</h2>
		<p class="muted lead-note center">いつものコースに、ひと手間のごほうびを。どれもトリミングと同じ日に受けられます。</p>

		<?php if ( $winwin_spa ) : ?>
			<div class="spa-list">
				<?php foreach ( $winwin_spa as $winwin_index => $winwin_item ) : ?>
					<article class="spa-item<?php echo 1 === $winwin_index % 2 ? ' is-reversed' : ''; ?>">
						<?php if ( has_post_thumbnail( $winwin_item->ID ) ) : ?>
							<div class="spa-photo">
								<?php winwin_thumbnail( $winwin_item->ID, 'large', array( 'alt' => get_the_title( $winwin_item ) ) ); ?>
							</div>
						<?php endif; ?>
						<div class="spa-text">
							<?php $winwin_brand = (string) get_post_meta( $winwin_item->ID, '_winwin_brand', true ); ?>
							<?php if ( $winwin_brand ) : ?>
								<p class="en-label spa-brand"><?php echo esc_html( $winwin_brand ); ?></p>
							<?php endif; ?>
							<h3><?php echo esc_html( get_the_title( $winwin_item ) ); ?></h3>
							<?php if ( $winwin_item->post_content ) : ?>
								<div class="prose small"><?php echo wp_kses_post( wpautop( $winwin_item->post_content ) ); ?></div>
							<?php endif; ?>
							<p class="spa-price num"><?php echo esc_html( (string) get_post_meta( $winwin_item->ID, '_winwin_price', true ) ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( $winwin_care ) : ?>
			<div class="care-wrap">
				<h3>ケアメニュー</h3>
				<dl class="care-list">
					<?php foreach ( $winwin_care as $winwin_item ) : ?>
						<div>
							<dt><?php echo esc_html( get_the_title( $winwin_item ) ); ?></dt>
							<dd class="num"><?php echo esc_html( (string) get_post_meta( $winwin_item->ID, '_winwin_price', true ) ); ?></dd>
						</div>
					<?php endforeach; ?>
				</dl>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
