/* Destination Gallery viewer. Without this script the image links still open the full-size file. */
( function () {
	'use strict';

	if ( typeof window.HTMLDialogElement !== 'function' ) {
		return;
	}

	var dialog = null;
	var parts = {};
	var state = { links: [], index: 0, opener: null, strings: {} };

	function el( tag, className, text ) {
		var node = document.createElement( tag );
		if ( className ) {
			node.className = className;
		}
		if ( text ) {
			node.textContent = text;
		}
		return node;
	}

	function format( template, a, b ) {
		return String( template ).replace( '%1$s', a ).replace( '%2$s', b );
	}

	function build() {
		dialog = el( 'dialog', 'kla-lightbox' );
		parts.figure = el( 'figure', 'kla-lightbox__figure' );
		parts.image = el( 'img', 'kla-lightbox__image' );
		parts.status = el( 'p', 'kla-lightbox__status' );
		parts.caption = el( 'figcaption', 'kla-lightbox__caption' );
		parts.bar = el( 'div', 'kla-lightbox__bar' );
		parts.counter = el( 'p', 'kla-lightbox__counter' );
		parts.prev = el( 'button', 'kla-lightbox__button kla-lightbox__prev' );
		parts.next = el( 'button', 'kla-lightbox__button kla-lightbox__next' );
		parts.close = el( 'button', 'kla-lightbox__button kla-lightbox__close' );

		parts.status.setAttribute( 'role', 'status' );
		parts.counter.setAttribute( 'aria-live', 'polite' );
		[ parts.prev, parts.next, parts.close ].forEach( function ( b ) {
			b.type = 'button';
		} );

		parts.figure.append( parts.image, parts.status, parts.caption );
		parts.bar.append( parts.counter, parts.prev, parts.next, parts.close );
		dialog.append( parts.figure, parts.bar );
		document.body.appendChild( dialog );

		parts.prev.addEventListener( 'click', function () {
			show( state.index - 1 );
		} );
		parts.next.addEventListener( 'click', function () {
			show( state.index + 1 );
		} );
		parts.close.addEventListener( 'click', function () {
			dialog.close();
		} );

		// A click on the backdrop lands on the dialog element itself.
		dialog.addEventListener( 'click', function ( event ) {
			if ( event.target === dialog ) {
				dialog.close();
			}
		} );

		dialog.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'ArrowLeft' && state.links.length > 1 ) {
				event.preventDefault();
				show( state.index - 1 );
			} else if ( event.key === 'ArrowRight' && state.links.length > 1 ) {
				event.preventDefault();
				show( state.index + 1 );
			}
		} );

		dialog.addEventListener( 'close', function () {
			document.documentElement.classList.remove( 'kla-lightbox-open' );
			parts.image.removeAttribute( 'src' );
			if ( state.opener && document.contains( state.opener ) ) {
				state.opener.focus();
			}
		} );

		parts.image.addEventListener( 'load', function () {
			parts.figure.removeAttribute( 'aria-busy' );
			parts.status.textContent = '';
			parts.image.hidden = false;
		} );

		parts.image.addEventListener( 'error', function () {
			if ( ! parts.image.getAttribute( 'src' ) ) {
				return;
			}
			parts.figure.removeAttribute( 'aria-busy' );
			parts.image.hidden = true;
			parts.status.textContent = state.strings.error || '';
		} );
	}

	function show( index ) {
		var total = state.links.length;
		state.index = ( index + total ) % total;
		var link = state.links[ state.index ];
		var caption = link.getAttribute( 'data-kla-caption' ) || '';

		parts.figure.setAttribute( 'aria-busy', 'true' );
		parts.image.hidden = true;
		parts.status.textContent = state.strings.loading || '';
		parts.image.alt = link.getAttribute( 'data-kla-alt' ) || '';
		parts.image.src = link.href;
		parts.caption.textContent = caption;
		parts.caption.hidden = caption === '';
		parts.counter.textContent = format( state.strings.counter || '%1$s / %2$s', state.index + 1, total );
	}

	function open( gallery, link ) {
		var strings = {};
		try {
			strings = JSON.parse( gallery.getAttribute( 'data-kla-lightbox' ) ) || {};
		} catch ( e ) {
			return false;
		}

		if ( ! dialog ) {
			build();
		}

		state.strings = strings;
		state.links = Array.prototype.slice.call( gallery.querySelectorAll( 'a.kla-gallery__link' ) );
		state.opener = link;

		dialog.setAttribute( 'aria-label', strings.dialog || '' );
		parts.prev.textContent = strings.prev || 'Previous';
		parts.next.textContent = strings.next || 'Next';
		parts.close.textContent = strings.close || 'Close';
		parts.prev.hidden = parts.next.hidden = state.links.length < 2;

		show( state.links.indexOf( link ) );
		document.documentElement.classList.add( 'kla-lightbox-open' );
		dialog.showModal();
		parts.close.focus();
		return true;
	}

	// Delegated, so galleries re-rendered by the Elementor editor keep working.
	document.addEventListener( 'click', function ( event ) {
		if ( event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey ) {
			return;
		}
		var link = event.target.closest ? event.target.closest( 'a.kla-gallery__link' ) : null;
		var gallery = link ? link.closest( '.kla-gallery[data-kla-lightbox]' ) : null;
		if ( ! gallery ) {
			return;
		}
		if ( open( gallery, link ) ) {
			event.preventDefault();
		}
	} );
}() );
