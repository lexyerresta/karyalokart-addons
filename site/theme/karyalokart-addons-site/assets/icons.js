/* Icon catalogue: search, category chips and the detail dialog for [kls_icon_catalog]. */
( function () {
	const root = document.querySelector( '.kls-icons' );
	if ( ! root ) {
		return;
	}
	const q = root.querySelector( '#kls-icon-q' );
	const count = root.querySelector( '.kls-icons__count' );
	const none = root.querySelector( '.kls-icons__none' );
	const chips = Array.from( root.querySelectorAll( '.kls-chip' ) );
	const groups = Array.from( root.querySelectorAll( '.kls-icons__group' ) ).map( ( g ) => [ g, Array.from( g.querySelectorAll( 'li' ) ) ] );
	const dialog = root.querySelector( '.kls-icon-dialog' );
	const lang = ( document.documentElement.lang || 'id' ).startsWith( 'en' ) ? 'en-US' : 'id-ID';
	const fill = ( text, value ) => text.replace( /%[ds]/, value );
	let group = '';
	let current = null;

	const header = document.querySelector( '.kls-header' );
	const setHead = () => root.style.setProperty( '--kls-head', ( header ? header.getBoundingClientRect().bottom : 0 ) + 'px' );
	setHead();
	window.addEventListener( 'resize', setHead );
	root.classList.add( 'is-ready' );

	function apply() {
		const raw = q.value.trim();
		const terms = raw.toLowerCase().split( /\s+/ ).filter( Boolean );
		let shown = 0;
		for ( const [ g, items ] of groups ) {
			const inGroup = ! group || g.dataset.group === group;
			const label = g.dataset.label;
			let n = 0;
			for ( const li of items ) {
				const ok = inGroup && terms.every( ( t ) => li.dataset.name.includes( t ) || label.includes( t ) );
				li.hidden = ! ok;
				n += ok ? 1 : 0;
			}
			g.hidden = 0 === n;
			shown += n;
		}
		const total = Number( root.dataset.total );
		count.textContent = shown === total
			? fill( root.dataset.textCount, total.toLocaleString( lang ) )
			: root.dataset.textPart.replace( '%1$s', shown.toLocaleString( lang ) ).replace( '%2$s', total.toLocaleString( lang ) );
		none.hidden = shown > 0;
		if ( ! shown ) {
			none.textContent = fill( root.dataset.textNone, raw );
		}
	}

	function pick( key, scroll ) {
		group = key;
		for ( const c of chips ) {
			c.setAttribute( 'aria-pressed', String( c.dataset.group === key ) );
		}
		history.replaceState( null, '', key ? '#' + key : location.pathname + location.search );
		apply();
		if ( scroll ) {
			const bar = root.querySelector( '.kls-icons__bar' );
			const top = root.querySelector( '.kls-icons__none' ).getBoundingClientRect().top + window.scrollY - bar.offsetHeight - parseFloat( root.style.getPropertyValue( '--kls-head' ) ) - 8;
			if ( window.scrollY > top ) {
				window.scrollTo( { top } );
			}
		}
	}

	let frame = 0;
	q.addEventListener( 'input', () => {
		cancelAnimationFrame( frame );
		frame = requestAnimationFrame( apply );
	} );
	for ( const c of chips ) {
		c.addEventListener( 'click', () => pick( c.dataset.group, true ) );
	}
	const fromHash = location.hash.slice( 1 );
	if ( fromHash && chips.some( ( c ) => c.dataset.group === fromHash ) ) {
		pick( fromHash, false );
		root.querySelector( '.kls-icons__bar' ).scrollIntoView();
	}

	// Detail dialog.
	const sized = ( svg, size ) => {
		const copy = svg.cloneNode( true );
		copy.setAttribute( 'width', size );
		copy.setAttribute( 'height', size );
		return copy;
	};
	const status = dialog.querySelector( '.kls-icon-dialog__status' );
	let timer = 0;
	function say( text ) {
		status.textContent = text;
		clearTimeout( timer );
		timer = setTimeout( () => ( status.textContent = '' ), 2500 );
	}
	function svgText( svg ) {
		const copy = sized( svg, 24 );
		copy.removeAttribute( 'aria-hidden' );
		copy.removeAttribute( 'focusable' );
		return copy.outerHTML;
	}
	async function copy( text ) {
		try {
			await navigator.clipboard.writeText( text );
		} catch ( e ) {
			const area = document.createElement( 'textarea' );
			area.value = text;
			area.setAttribute( 'readonly', '' );
			area.style.position = 'fixed';
			area.style.opacity = '0';
			dialog.appendChild( area );
			area.select();
			document.execCommand( 'copy' );
			area.remove();
		}
		say( root.dataset.textCopied );
	}

	root.addEventListener( 'click', ( event ) => {
		const item = event.target.closest( '.kls-icons__item' );
		if ( ! item ) {
			return;
		}
		const svg = item.querySelector( 'svg' );
		current = { name: item.parentElement.dataset.name, svg };
		dialog.querySelector( '#kls-icon-dialog-name' ).textContent = current.name;
		// Elementor shows and searches the names with spaces: "user plus", not "user-plus".
		current.term = current.name.replace( /-/g, ' ' );
		dialog.querySelector( '.kls-icon-dialog__term' ).textContent = current.term;
		dialog.querySelector( '.kls-icon-dialog__big' ).replaceChildren( sized( svg, 96 ) );
		for ( const slot of dialog.querySelectorAll( '[data-size]' ) ) {
			slot.replaceChildren( sized( svg, slot.dataset.size ) );
		}
		status.textContent = '';
		dialog.showModal();
	} );
	dialog.addEventListener( 'click', ( event ) => {
		if ( event.target === dialog ) {
			dialog.close();
			return;
		}
		const button = event.target.closest( '[data-act]' );
		if ( ! button || ! current ) {
			return;
		}
		const act = button.dataset.act;
		if ( 'close' === act ) {
			dialog.close();
		} else if ( 'name' === act ) {
			copy( current.term );
		} else if ( 'svg' === act ) {
			copy( svgText( current.svg ) );
		} else if ( 'download' === act ) {
			const url = URL.createObjectURL( new Blob( [ svgText( current.svg ) + '\n' ], { type: 'image/svg+xml' } ) );
			const link = document.createElement( 'a' );
			link.href = url;
			link.download = current.name + '.svg';
			document.body.appendChild( link );
			link.click();
			link.remove();
			setTimeout( () => URL.revokeObjectURL( url ), 1000 );
		}
	} );
}() );
