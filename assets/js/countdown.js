/* Countdown: keeps the server-rendered numbers running and swaps in the end message (or hides the widget)
   when time is up. Without this script the numbers stay as rendered and the end date is still in the text. */
( function () {
	'use strict';

	function pad( n ) {
		return n < 10 ? '0' + n : String( n );
	}

	function setup( box ) {
		if ( box.getAttribute( 'data-kla-ready' ) ) {
			return;
		}
		box.setAttribute( 'data-kla-ready', '1' );
		var end = Number( box.getAttribute( 'data-kla-end' ) );
		var units = box.querySelector( '.kla-countdown__units' );
		if ( ! end || ! units ) {
			return;
		}
		var values = {};
		var cells = box.querySelectorAll( '[data-kla-unit]' );
		for ( var i = 0; i < cells.length; i++ ) {
			values[ cells[ i ].getAttribute( 'data-kla-unit' ) ] = cells[ i ];
		}
		var timer;

		function finish() {
			window.clearInterval( timer );
			if ( box.getAttribute( 'data-kla-after' ) === 'hide' ) {
				box.hidden = true;
				return;
			}
			units.hidden = true;
			var date = box.querySelector( '.kla-countdown__date' );
			var message = box.querySelector( '.kla-countdown__end' );
			if ( date ) {
				date.hidden = true;
			}
			if ( message ) {
				message.hidden = false;
			}
		}

		function tick() {
			var left = Math.floor( ( end - Date.now() ) / 1000 );
			if ( left <= 0 ) {
				finish();
				return;
			}
			var parts = {
				d: Math.floor( left / 86400 ),
				h: Math.floor( ( left % 86400 ) / 3600 ),
				m: Math.floor( ( left % 3600 ) / 60 ),
				s: left % 60
			};
			for ( var key in values ) {
				var text = key === 'd' ? String( parts.d ) : pad( parts[ key ] );
				if ( values[ key ].textContent !== text ) {
					values[ key ].textContent = text;
				}
			}
		}

		tick();
		timer = window.setInterval( tick, values.s ? 1000 : 15000 );
	}

	function init( root ) {
		var boxes = ( root || document ).querySelectorAll( '.kla-countdown' );
		for ( var i = 0; i < boxes.length; i++ ) {
			setup( boxes[ i ] );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			init( document );
		} );
	} else {
		init( document );
	}

	// The Elementor editor re-renders a widget after each change.
	function hookEditor() {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/kla-countdown.default', function ( $scope ) {
			init( $scope[ 0 ] );
		} );
	}
	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		hookEditor();
	} else if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', hookEditor );
	}
} )();
