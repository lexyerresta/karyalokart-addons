/* Image Comparison: shows the range input and moves the divider. Without this script the two
   images are shown one after the other. */
( function () {
	'use strict';

	function update( figure, input ) {
		var value = Math.max( 0, Math.min( 100, Number( input.value ) || 0 ) );
		figure.style.setProperty( '--kla-pos', value + '%' );
		var template = figure.getAttribute( 'data-kla-valuetext' );
		if ( template ) {
			input.setAttribute( 'aria-valuetext', template.replace( '%s', value + '%' ) );
		}
	}

	function setup( figure ) {
		var input = figure.querySelector( '.kla-compare__range' );
		if ( ! input || figure.classList.contains( 'kla-compare--ready' ) ) {
			return;
		}
		input.hidden = false;
		figure.classList.add( 'kla-compare--ready' );
		update( figure, input );
		input.addEventListener( 'input', function () {
			update( figure, input );
		} );
	}

	function init( root ) {
		var figures = ( root || document ).querySelectorAll( '.kla-compare' );
		for ( var i = 0; i < figures.length; i++ ) {
			setup( figures[ i ] );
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
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/kla-image-comparison.default', function ( $scope ) {
			init( $scope[ 0 ] );
		} );
	}
	if ( window.elementorFrontend && window.elementorFrontend.hooks ) {
		hookEditor();
	} else if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/frontend/init', hookEditor );
	}
} )();
