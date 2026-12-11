/* Design & Discovery page: the "Where are you starting?" chooser. Without JS, every path shows. */
( function () {
	var root = document.querySelector( '.nhh-paths' );
	if ( ! root ) { return; }
	var btns = Array.prototype.slice.call( root.querySelectorAll( '.nhh-paths__btn' ) );
	var paths = Array.prototype.slice.call( root.querySelectorAll( '.nhh-paths__path' ) );
	// The inquiry form's "What are you planning?" choice for each path.
	var formChoice = { land: 'Custom home', lot: 'Build on my lot', renovation: 'Renovation' };
	root.classList.add( 'is-interactive' );

	function setForm( key ) {
		var sel = document.querySelector( '#input_1_4' );
		if ( ! sel || ! formChoice[ key ] || ( sel.value && sel.dataset.nhhSetBy !== 'path' ) ) { return; }
		sel.value = formChoice[ key ];
		sel.dataset.nhhSetBy = 'path';
		sel.dispatchEvent( new Event( 'change', { bubbles: true } ) );
	}

	function show( key, remember ) {
		if ( ! paths.some( function ( p ) { return p.dataset.path === key; } ) ) { key = paths[ 0 ].dataset.path; }
		btns.forEach( function ( b ) {
			var on = b.dataset.path === key;
			b.setAttribute( 'aria-selected', on ? 'true' : 'false' );
			b.setAttribute( 'tabindex', on ? '0' : '-1' );
		} );
		paths.forEach( function ( p ) { p.hidden = p.dataset.path !== key; } );
		if ( remember && window.history && history.replaceState ) {
			var url = new URL( window.location.href );
			url.searchParams.set( 'path', key );
			history.replaceState( null, '', url.toString() );
		}
		setForm( key );
	}

	btns.forEach( function ( b, i ) {
		b.addEventListener( 'click', function () { show( b.dataset.path, true ); } );
		b.addEventListener( 'keydown', function ( e ) {
			var k = -1;
			if ( 'ArrowRight' === e.key ) { k = ( i + 1 ) % btns.length; }
			if ( 'ArrowLeft' === e.key ) { k = ( i - 1 + btns.length ) % btns.length; }
			if ( k > -1 ) { e.preventDefault(); btns[ k ].focus(); show( btns[ k ].dataset.path, true ); }
		} );
	} );
	var start = new URLSearchParams( window.location.search ).get( 'path' );
	show( start || paths[ 0 ].dataset.path, false );
	if ( start ) {
		window.addEventListener( 'load', function () { root.scrollIntoView( { block: 'start' } ); } );
	}
	// Gravity Forms may draw the form after this script runs.
	document.addEventListener( 'gform_post_render', function () {
		var on = btns.filter( function ( b ) { return 'true' === b.getAttribute( 'aria-selected' ); } )[ 0 ];
		if ( on ) { setForm( on.dataset.path ); }
	} );
}() );
