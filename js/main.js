( function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {

		/* Mobile navigation toggle */
		var toggle = document.querySelector( '.nav-toggle' );
		var menu = document.getElementById( 'primary-menu' );

		if ( toggle && menu ) {
			toggle.addEventListener( 'click', function () {
				var isOpen = menu.classList.toggle( 'is-open' );
				toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			} );

			menu.querySelectorAll( 'a' ).forEach( function ( link ) {
				link.addEventListener( 'click', function () {
					menu.classList.remove( 'is-open' );
					toggle.setAttribute( 'aria-expanded', 'false' );
				} );
			} );
		}

		/* Smooth scroll with sticky header offset */
		var header = document.querySelector( '.site-header' );
		var headerHeight = header ? header.offsetHeight : 0;

		document.querySelectorAll( 'a[href*="#"]' ).forEach( function ( link ) {
			link.addEventListener( 'click', function ( e ) {
				var url = link.getAttribute( 'href' );
				var hashIndex = url.indexOf( '#' );
				if ( hashIndex === -1 ) {
					return;
				}

				var hash = url.substring( hashIndex + 1 );
				if ( ! hash ) {
					return;
				}

				var target = document.getElementById( hash );
				var samePage = url.charAt( 0 ) === '#' || url.indexOf( window.location.pathname ) !== -1;

				if ( target && samePage ) {
					e.preventDefault();
					var top = target.getBoundingClientRect().top + window.pageYOffset - headerHeight;
					window.scrollTo( { top: top, behavior: 'smooth' } );
				}
			} );
		} );

		/* Car gallery thumbnail switcher */
		var mainImage = document.getElementById( 'car-main-image' );
		var thumbs = document.querySelectorAll( '.car-thumb' );

		thumbs.forEach( function ( thumb ) {
			thumb.addEventListener( 'click', function () {
				if ( ! mainImage ) {
					return;
				}
				mainImage.src = thumb.dataset.full;
				thumbs.forEach( function ( t ) {
					t.classList.remove( 'is-active' );
				} );
				thumb.classList.add( 'is-active' );
			} );
		} );
	} );
} )();
