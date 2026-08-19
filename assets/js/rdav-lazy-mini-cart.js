( function () {
	'use strict';

	var toggleSelector = '.elementor-menu-cart__toggle, .elementor-menu-cart__toggle_button';
	var request;
	var loaded = false;

	function replaceFragments( fragments ) {
		Object.keys( fragments || {} ).forEach( function ( selector ) {
			var template = document.createElement( 'template' );
			template.innerHTML = fragments[ selector ].trim();

			document.querySelectorAll( selector ).forEach( function ( element ) {
				var replacement = template.content.firstElementChild;

				if ( replacement ) {
					element.replaceWith( replacement.cloneNode( true ) );
				}
			} );
		} );
	}

	function refreshMiniCart() {
		if ( loaded || request || ! window.rdavMiniCart ) {
			return;
		}

		request = fetch( window.rdavMiniCart.endpoint, {
			credentials: 'same-origin',
			method: 'POST'
		} )
			.then( function ( response ) {
				if ( ! response.ok ) {
					throw new Error( 'Mini-cart refresh failed.' );
				}

				return response.json();
			} )
			.then( function ( data ) {
				replaceFragments( data.fragments );
				loaded = true;
				document.body.dispatchEvent( new CustomEvent( 'wc_fragments_refreshed' ) );

				if ( window.jQuery ) {
					window.jQuery( document.body ).trigger( 'wc_fragments_refreshed' );
				}
			} )
			.catch( function () {
				request = null;
			} );
	}

	document.addEventListener( 'click', function ( event ) {
		if ( event.target.closest( toggleSelector ) ) {
			refreshMiniCart();
		}
	} );
}() );
