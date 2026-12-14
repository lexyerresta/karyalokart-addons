/* Opening Hours: marks today's row and shows "Open now" or "Closed now", using the site's time zone offset
   so the answer is the same wherever the visitor is. Without this script the hours list still shows. */
( function () {
	'use strict';

	function siteNow( offset ) {
		var now = new Date( Date.now() + offset * 60000 );
		return { day: now.getUTCDay(), minutes: now.getUTCHours() * 60 + now.getUTCMinutes() };
	}

	function isOpen( rows, now ) {
		for ( var i = 0; i < rows.length; i++ ) {
			var row = rows[ i ];
			if ( ! row.hasAttribute( 'data-kla-from' ) ) {
				continue;
			}
			var day = Number( row.getAttribute( 'data-kla-day' ) );
			var from = Number( row.getAttribute( 'data-kla-from' ) );
			var to = Number( row.getAttribute( 'data-kla-to' ) );
			if ( to > from ) {
				if ( day === now.day && now.minutes >= from && now.minutes < to ) {
					return true;
				}
			} else if ( to < from ) {
				// Past midnight: open from "from" until the end of this day, and until "to" the next day.
				if ( ( day === now.day && now.minutes >= from ) || ( ( day + 1 ) % 7 === now.day && now.minutes < to ) ) {
					return true;
				}
			} else if ( day === now.day ) {
				return true;
			}
		}
		return false;
	}

	function update( box ) {
		var now = siteNow( Number( box.getAttribute( 'data-kla-offset' ) ) || 0 );
		var rows = box.querySelectorAll( '.kla-hours__row' );
		for ( var i = 0; i < rows.length; i++ ) {
			var today = Number( rows[ i ].getAttribute( 'data-kla-day' ) ) === now.day;
			rows[ i ].classList.toggle( 'kla-hours__row--today', today );
		}
		var status = box.querySelector( '.kla-hours__status' );
		if ( status ) {
			var open = isOpen( rows, now );
			status.textContent = status.getAttribute( open ? 'data-kla-open' : 'data-kla-closed' );
			status.classList.toggle( 'kla-hours__status--open', open );
			status.hidden = false;
		}
	}

	function init( root ) {
		var boxes = ( root || document ).querySelectorAll( '.kla-hours' );
		for ( var i = 0; i < boxes.length; i++ ) {
			update( boxes[ i ] );
		}
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			init( document );
		} );
	} else {
		init( document );
	}
	window.setInterval( function () {
		init( document );
	}, 60000 );

	function hookEditor() {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/kla-opening-hours.default', function ( $scope ) {
			init( $scope[ 0 ] );
		} );
	}
	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		hookEditor();
	} else if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', hookEditor );
	}
} )();
