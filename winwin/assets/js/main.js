/**
 * winwin テーマの動き
 *
 * 1) トップの写真を、静止4秒 → 1.4秒かけて溶かしながら入れ替える
 * 2) フッターに着いたら、固定のLINEボタンを消す
 *
 * どちらも「低刺激設定（prefers-reduced-motion）」のときは止める。
 * 止めないと、CSSでフェード時間が0になり、5.4秒ごとのハードカットになってしまう。
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/* --- 1) ヒーローのクロスフェード ------------------------------- */
	var HOLD_MS = 4000;
	var FADE_MS = 1400;

	var stage = document.querySelector( '[data-hero-stage]' );
	if ( stage && ! reduceMotion ) {
		var slides = stage.querySelectorAll( '.hero-slide' );
		if ( slides.length > 1 ) {
			var current = 0;
			setInterval( function () {
				slides[ current ].classList.remove( 'is-current' );
				current = ( current + 1 ) % slides.length;
				slides[ current ].classList.add( 'is-current' );
			}, HOLD_MS + FADE_MS );
		}
	}

	/* --- 2) フッターに着いたらLINEボタンを引っ込める ---------------- */
	var cta = document.getElementById( 'line-cta' );
	var footer = document.querySelector( '.site-footer' );

	if ( cta && footer && 'IntersectionObserver' in window ) {
		var observer = new IntersectionObserver(
			function ( entries ) {
				cta.classList.toggle( 'is-hidden', entries[ 0 ].isIntersecting );
			},
			{ rootMargin: '0px 0px -10% 0px' }
		);
		observer.observe( footer );
	}
}() );
