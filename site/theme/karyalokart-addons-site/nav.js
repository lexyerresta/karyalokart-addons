// Header behaviour: the small-screen menu. Without JavaScript the menu stays visible.
( function () {
	var root = document.documentElement;
	root.classList.add( 'kls-js' );

	var button = document.querySelector( '.kls-menu-toggle' );
	var nav = document.getElementById( 'kls-nav' );
	if ( ! button || ! nav ) {
		return;
	}
	function setOpen( open ) {
		button.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		nav.classList.toggle( 'is-open', open );
	}
	button.addEventListener( 'click', function () {
		setOpen( button.getAttribute( 'aria-expanded' ) !== 'true' );
	} );
	document.addEventListener( 'keydown', function ( event ) {
		if ( event.key === 'Escape' && nav.classList.contains( 'is-open' ) ) {
			setOpen( false );
			button.focus();
		}
	} );
	nav.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( 'a' ) ) {
			setOpen( false );
		}
	} );

	// Phones: the demo-page widget list starts closed so the demo is on screen first.
	var sidebar = document.querySelector( '.kls-sidebar' );
	if ( sidebar && window.matchMedia( '(max-width: 63.99rem)' ).matches ) {
		sidebar.open = false;
	}
} )();
