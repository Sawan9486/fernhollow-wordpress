/**
 * Two small jobs on the public pages: mark today in the opening hours, and play
 * each entrance once. Without this script everything is still there and readable.
 */
( () => {
	const { timeZone, today: todayLabel } = window.fernhollowView || {};

	/* Today, by the clinic's clock and not the visitor's. */
	const dayAtClinic = () => {
		const language = document.documentElement.lang || 'en';
		const options = { weekday: 'long' };
		try {
			return new Intl.DateTimeFormat( language, { ...options, timeZone } ).format();
		} catch {
			// Old browsers don't know zones written as "+02:00".
			return new Intl.DateTimeFormat( language, options ).format();
		}
	};

	const rows = [ ...document.querySelectorAll( '.is-style-hours tr' ) ].map( ( row ) => {
		const cell = row.cells[ 0 ];
		const name = cell.textContent.trim();
		const day = document.createElement( 'span' );
		day.className = 'fernhollow-day';
		day.append( ...cell.childNodes );
		cell.append( day );
		row.classList.toggle( 'is-closed', ! /\d/.test( row.cells[ row.cells.length - 1 ].textContent ) );
		return { row, cell, name: name.toLowerCase() };
	} );

	const markToday = () => {
		const today = dayAtClinic().toLowerCase();
		for ( const { row, cell, name } of rows ) {
			const isToday = name === today;
			if ( row.classList.contains( 'is-today' ) === isToday ) {
				continue;
			}
			row.classList.toggle( 'is-today', isToday );
			cell.querySelector( '.fernhollow-today' )?.remove();
			if ( isToday ) {
				const word = document.createElement( 'span' );
				word.className = 'fernhollow-today';
				word.textContent = todayLabel;
				cell.append( ' ', word );
			}
		}
	};

	if ( rows.length ) {
		markToday();
		// A page left open overnight is still right.
		document.addEventListener( 'visibilitychange', markToday );
	}

	/* A click beside the open menu closes it, as people expect of a panel. */
	document.addEventListener( 'click', ( { target } ) => {
		if ( target instanceof Element && target.matches( '.fernhollow-menu .is-menu-open' ) ) {
			target.querySelector( '.wp-block-navigation-overlay-close' )?.click();
		}
	} );

	/* Entrances. Only what is still off screen waits, so nobody sees content vanish. */
	if ( window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches || ! ( 'IntersectionObserver' in window ) ) {
		return;
	}

	const waiting = [
		...document.querySelectorAll( '.fernhollow-settle, .fernhollow-map, .is-style-steps, .is-style-steps-across' ),
	].filter( ( element ) => element.getBoundingClientRect().top >= window.innerHeight );

	const observer = new IntersectionObserver(
		( entries ) => {
			for ( const { target, isIntersecting } of entries ) {
				if ( isIntersecting ) {
					target.classList.replace( 'fernhollow-waiting', 'fernhollow-playing' );
					observer.unobserve( target );
				}
			}
		},
		{ threshold: 0.2 }
	);

	for ( const element of waiting ) {
		element.classList.add( 'fernhollow-waiting' );
		observer.observe( element );
	}

	// Paper doesn't scroll, so nothing may be waiting when the page prints.
	window.addEventListener( 'beforeprint', () => {
		observer.disconnect();
		waiting.forEach( ( element ) => element.classList.remove( 'fernhollow-waiting', 'fernhollow-playing' ) );
	} );
} )();
