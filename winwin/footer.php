<?php
/**
 * フッターと、常時出しているLINEボタン
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;
?>
</main><!-- /.site-main -->

<footer class="site-footer">
	<div class="footer-logo">
		<img src="<?php echo esc_url( WINWIN_URI . '/assets/images/logo.svg' ); ?>"
			alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="150" height="116" loading="lazy">
	</div>

	<div class="footer-info">
		<p><?php echo esc_html( winwin_store( 'address' ) ); ?></p>
		<p>
			<a class="num" href="tel:<?php echo esc_attr( winwin_store( 'tel' ) ); ?>"><?php echo esc_html( winwin_store( 'tel' ) ); ?></a>
			<span class="sep" aria-hidden="true">/</span>
			<span class="num"><?php echo esc_html( winwin_store( 'hours' ) ); ?></span>
			<span class="sep" aria-hidden="true">/</span>
			<?php echo esc_html( winwin_store( 'holidays' ) ); ?>
		</p>
	</div>

	<p class="footer-links">
		<?php if ( winwin_store( 'line_url' ) ) : ?>
			<a class="underline" href="<?php echo esc_url( winwin_store( 'line_url' ) ); ?>" target="_blank" rel="noopener">LINEでご予約</a>
		<?php endif; ?>
		<a class="underline" href="<?php echo esc_url( winwin_store( 'instagram' ) ); ?>" target="_blank" rel="noopener">Instagram</a>
	</p>

	<p class="footer-reg"><?php echo esc_html( winwin_store( 'registration' ) ); ?></p>
	<p class="footer-copy">&copy; <?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
</footer>

<?php if ( winwin_store( 'line_url' ) ) : ?>
	<a class="line-cta" id="line-cta" href="<?php echo esc_url( winwin_store( 'line_url' ) ); ?>" target="_blank" rel="noopener">LINEでご予約</a>
<?php endif; ?>

<?php wp_footer(); ?>
</body>
</html>
