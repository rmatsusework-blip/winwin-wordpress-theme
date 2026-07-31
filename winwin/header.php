<?php
/**
 * ヘッダー
 *
 * @package winwin
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#content">本文へ移動</a>

<header class="site-header">
	<a class="logo-link" href="<?php echo esc_url( home_url( '/' ) ); ?>" aria-label="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?> ホームへ">
		<?php if ( has_custom_logo() ) : ?>
			<?php the_custom_logo(); ?>
		<?php else : ?>
			<img src="<?php echo esc_url( WINWIN_URI . '/assets/images/logo.svg' ); ?>"
				alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="104" height="81">
		<?php endif; ?>
	</a>

	<nav aria-label="メイン">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'nav-list',
				'depth'          => 1,
				'fallback_cb'    => 'winwin_default_nav',
				'link_before'    => '<span class="nav-link">',
				'link_after'     => '</span>',
			)
		);
		?>
	</nav>
</header>

<main id="content" class="site-main">
