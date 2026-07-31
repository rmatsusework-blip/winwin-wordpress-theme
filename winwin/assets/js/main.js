/**
 * winwin テーマの動き
 *
 * 1) トップの写真を、静止4秒 → 1.4秒かけて溶かしながら入れ替える
 * 2) フッターに着いたら、固定のLINEボタンを消す
 * 3) 笑顔の壁が視界に入ったら、列ごとにふわっと現れる
 * 4) 足あと（PC＝本文の裏を歩き回る／SP＝切れ目を歩く）
 *
 * どれも「低刺激設定（prefers-reduced-motion）」のときは動かさず、最初から見えている状態にする。
 * 止めないと、CSSでフェード時間が0になり、ふんわりではなくハードカットになってしまう。
 *
 * 依存ライブラリなし（jQuery も使っていない）。
 */
( function () {
	'use strict';

	var reduceMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

	/** 肉球ひとつのSVG（PHP側の winwin_paw_mark() と同じ形） */
	function pawSvg() {
		var pads = [ [ -4.4, -1.4 ], [ -1.5, -3.1 ], [ 1.5, -3.1 ], [ 4.4, -1.4 ] ];
		var shapes = '<ellipse cx="0" cy="3.2" rx="3.4" ry="2.7"/>';
		pads.forEach( function ( p ) {
			shapes += '<ellipse cx="' + p[ 0 ] + '" cy="' + p[ 1 ] + '" rx="1.5" ry="2"/>';
		} );
		return '<svg viewBox="0 0 20 20" aria-hidden="true" focusable="false">' +
			'<g transform="translate(10 10) rotate(12) scale(1.05)" fill="currentColor">' + shapes + '</g></svg>';
	}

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
		var ctaObserver = new IntersectionObserver(
			function ( entries ) {
				cta.classList.toggle( 'is-hidden', entries[ 0 ].isIntersecting );
			},
			{ rootMargin: '0px 0px -10% 0px' }
		);
		ctaObserver.observe( footer );
	}

	/* --- 3) 笑顔の壁がふわっと現れる ------------------------------- */
	var wallItems = document.querySelectorAll( '[data-wall-item]' );

	if ( wallItems.length ) {
		if ( reduceMotion || ! ( 'IntersectionObserver' in window ) ) {
			wallItems.forEach( function ( el ) {
				el.style.transform = el.dataset.final || '';
				el.classList.add( 'is-on' );
			} );
		} else {
			var wallObserver = new IntersectionObserver(
				function ( entries ) {
					entries.forEach( function ( entry ) {
						if ( ! entry.isIntersecting ) {
							return;
						}
						var el = entry.target;
						el.style.transform = el.dataset.final || '';
						el.classList.add( 'is-on' );
						wallObserver.unobserve( el );
					} );
				},
				{ rootMargin: '0px 0px -8% 0px' }
			);
			wallItems.forEach( function ( el, i ) {
				// 8枚ごとに区切って、少しずつ遅らせる＝列が順に貼られていくように見える
				el.style.transitionDelay = ( i % 8 ) * 60 + 'ms';
				wallObserver.observe( el );
			} );
		}
	}

	/* --- 足あと共通: スクロールで「目標の歩数」を決め、
	       実際は一定のテンポで一歩ずつ進む。速くスクロールしても歩く速さは変わらない。
	       一度ついた足あとは消えない（上に戻っても残る）。 -------------- */
	var STEP_MS = 100;

	function walk( paws, measure ) {
		if ( ! paws.length ) {
			return;
		}
		if ( reduceMotion ) {
			paws.forEach( function ( el ) {
				el.classList.add( 'is-on' );
			} );
			return;
		}

		var target = 0;
		var shown = 0;
		var raf = 0;

		function update() {
			raf = 0;
			target = Math.max( target, measure() );
		}
		function onScroll() {
			if ( ! raf ) {
				raf = window.requestAnimationFrame( update );
			}
		}

		update();
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', onScroll );

		setInterval( function () {
			if ( shown < target && shown < paws.length ) {
				paws[ shown ].classList.add( 'is-on' );
				shown++;
			}
		}, STEP_MS );
	}

	/* --- 4a) PC: 本文の裏を歩き回る散歩ルート ---------------------- */
	var STRIDE = 96; // 歩幅(px)
	var AMP = 26;    // うねりの振れ幅(px)
	var GAIT = 11;   // 左右の足の開き(px)

	/**
	 * 通過点をつないで、一歩ずつの足あとの座標と向きを作る。
	 * 直線ではなくサインカーブでうねらせ、左右の足を互い違いにずらす。
	 */
	function buildPrints( points ) {
		var prints = [];
		for ( var i = 0; i < points.length - 1; i++ ) {
			var a = points[ i ];
			var b = points[ i + 1 ];
			var dx = b.x - a.x;
			var dy = b.y - a.y;
			var len = Math.hypot( dx, dy );
			if ( len < 1 ) {
				continue;
			}
			var steps = Math.max( 2, Math.round( len / STRIDE ) );
			var ux = dx / len;
			var uy = dy / len;   // 進行方向
			var px = -uy;
			var py = ux;         // 進行方向に垂直
			var waves = Math.max( 1, Math.round( len / 420 ) );

			for ( var k = ( 0 === i ? 0 : 1 ); k <= steps; k++ ) {
				var t = k / steps;
				var wiggle = Math.sin( t * Math.PI * waves ) * AMP;
				var gait = ( 0 === prints.length % 2 ? -1 : 1 ) * GAIT;
				var slope = ( Math.cos( t * Math.PI * waves ) * Math.PI * waves * AMP ) / len;
				var angle = ( Math.atan2( uy + py * slope, ux + px * slope ) * 180 ) / Math.PI +
					90 + ( 0 === prints.length % 2 ? -10 : 10 );

				prints.push( {
					x: a.x + dx * t + px * ( wiggle + gait ),
					y: a.y + dy * t + py * ( wiggle + gait ),
					angle: angle,
				} );
			}
		}
		return prints;
	}

	document.querySelectorAll( '.paw-journey' ).forEach( function ( layer ) {
		var main = layer.parentElement;
		var route;
		try {
			route = JSON.parse( layer.dataset.pawRoute || '[]' );
		} catch ( e ) {
			return;
		}
		if ( ! main || ! route.length ) {
			return;
		}

		var paws = [];

		function rebuild() {
			var mainRect = main.getBoundingClientRect();
			var points = [];

			route.forEach( function ( stop ) {
				var el = main.querySelector( stop.sel );
				if ( ! el ) {
					return;
				}
				var r = el.getBoundingClientRect();
				var yBase = 'top' === stop.edge ? r.top
					: ( 'bottom' === stop.edge ? r.bottom : ( r.top + r.bottom ) / 2 );
				points.push( {
					x: ( stop.x / 100 ) * mainRect.width,
					y: yBase - mainRect.top + ( stop.dy || 0 ) + ( stop.dyFrac || 0 ) * r.height,
				} );
			} );

			var prints = buildPrints( points );
			layer.innerHTML = '';
			paws = prints.map( function ( p ) {
				var span = document.createElement( 'span' );
				span.className = 'paw';
				span.style.left = p.x + 'px';
				span.style.top = p.y + 'px';
				span.style.transform = 'translate(-50%,-50%) rotate(' + p.angle + 'deg)';
				span.innerHTML = pawSvg();
				layer.appendChild( span );
				return span;
			} );

			walk( paws, function () {
				// レイヤーの上端からの距離で「もう見えたところ」を測る
				var top = layer.getBoundingClientRect().top;
				var limit = window.innerHeight * 0.85 - top;
				var n = 0;
				while ( n < prints.length && prints[ n ].y < limit ) {
					n++;
				}
				return n;
			} );
		}

		// PCの幅でだけ敷く（SPは「切れ目の通り道」を使う）
		if ( window.matchMedia( '(min-width: 1024px)' ).matches ) {
			// 画像の高さが確定してから測る（測り直すと足あとが本文とずれる）
			if ( 'complete' === document.readyState ) {
				rebuild();
			} else {
				window.addEventListener( 'load', rebuild );
			}
		}
	} );

	/* --- 4b) SP: セクションの切れ目を歩く通り道 -------------------- */
	var WAVES = 2.2; // うねりの回数

	document.querySelectorAll( '.paw-trail' ).forEach( function ( box ) {
		var count = parseInt( box.dataset.prints || '10', 10 );
		var height = box.offsetHeight || 96;
		var paws = [];

		for ( var i = 0; i < count; i++ ) {
			var t = i / ( count - 1 );
			var x = 6 + t * 88;                                  // %
			var y = 50 + Math.sin( t * Math.PI * WAVES ) * 24;   // %
			var slope = Math.cos( t * Math.PI * WAVES ) * Math.PI * WAVES * 24;
			// 肉球は上向きが基準なので、進行方向（接線）へ向けて+90°
			var angle = ( Math.atan2( slope * ( height / 100 ), 88 ) * 180 ) / Math.PI + 90;
			var side = 0 === i % 2 ? -1 : 1;                     // 左足／右足

			var span = document.createElement( 'span' );
			span.className = 'paw';
			span.style.left = x + '%';
			span.style.top = ( y + side * 8 ) + '%';
			span.style.transform = 'translate(-50%,-50%) rotate(' + ( angle + side * 12 ) + 'deg)';
			span.innerHTML = pawSvg();
			box.appendChild( span );
			paws.push( span );
		}

		walk( paws, function () {
			var r = box.getBoundingClientRect();
			var vh = window.innerHeight;
			// 画面下端に見えてから画面中程を過ぎるまでを 0→1 に均して歩数にする
			var progress = Math.min( 1, Math.max( 0, ( vh - r.top ) / ( vh * 0.55 + r.height ) ) );
			return Math.round( progress * count );
		} );
	} );
}() );
