/**
 * Stops a second press of the button while the first is on its way.
 */
( () => {
	const form = document.querySelector( '.wp-block-fernhollow-request-form form' );
	const button = form?.querySelector( 'button[type="submit"]' );
	if ( ! button ) {
		return;
	}
	const words = button.textContent;

	form.addEventListener( 'submit', ( event ) => {
		if ( button.getAttribute( 'aria-disabled' ) === 'true' ) {
			event.preventDefault();
			return;
		}
		button.setAttribute( 'aria-disabled', 'true' );
		button.textContent = button.dataset.sending;
	} );

	// Back from the next page, the form can be sent again.
	window.addEventListener( 'pageshow', () => {
		button.removeAttribute( 'aria-disabled' );
		button.textContent = words;
	} );
} )();
