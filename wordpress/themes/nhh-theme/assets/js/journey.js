/* Process page: turns the 7-step list into a clickable stepper. Without JS, every step shows. */
( function () {
	document.querySelectorAll( '.nhh-journey' ).forEach( function ( root ) {
		var tabs = Array.prototype.slice.call( root.querySelectorAll( '.nhh-journey__tab' ) );
		var panels = Array.prototype.slice.call( root.querySelectorAll( '.nhh-journey__panel' ) );
		var bar = root.querySelector( '.nhh-journey__progress' );
		var prev = root.querySelector( '.nhh-journey__prev' );
		var next = root.querySelector( '.nhh-journey__next' );
		var current = 0;
		root.classList.add( 'is-interactive' );
		tabs.forEach( function ( t ) { t.setAttribute( 'role', 'tab' ); } );
		panels.forEach( function ( p ) { p.setAttribute( 'role', 'tabpanel' ); p.setAttribute( 'tabindex', '0' ); } );

		function show( i, focus ) {
			current = Math.max( 0, Math.min( tabs.length - 1, i ) );
			tabs.forEach( function ( t, k ) {
				var on = k === current;
				t.setAttribute( 'aria-selected', on ? 'true' : 'false' );
				t.setAttribute( 'tabindex', on ? '0' : '-1' );
				t.parentNode.classList.toggle( 'is-done', k < current );
				t.parentNode.classList.toggle( 'is-current', on );
			} );
			panels.forEach( function ( p, k ) { p.hidden = k !== current; } );
			if ( bar ) { bar.style.width = ( current / ( tabs.length - 1 ) * 100 ) + '%'; }
			prev.disabled = current === 0;
			next.disabled = current === tabs.length - 1;
			if ( focus ) { tabs[ current ].focus(); }
		}

		tabs.forEach( function ( t, k ) {
			t.addEventListener( 'click', function () { show( k ); } );
			t.addEventListener( 'keydown', function ( e ) {
				if ( 'ArrowRight' === e.key || 'ArrowDown' === e.key ) { e.preventDefault(); show( current + 1, true ); }
				if ( 'ArrowLeft' === e.key || 'ArrowUp' === e.key ) { e.preventDefault(); show( current - 1, true ); }
				if ( 'Home' === e.key ) { e.preventDefault(); show( 0, true ); }
				if ( 'End' === e.key ) { e.preventDefault(); show( tabs.length - 1, true ); }
			} );
		} );
		prev.addEventListener( 'click', function () { show( current - 1 ); } );
		next.addEventListener( 'click', function () { show( current + 1 ); } );
		show( 0 );
	} );
}() );
