document.addEventListener( 'DOMContentLoaded', () => {
	const dialog = document.getElementById( 'primaryNavDialog' );
	if ( ! dialog ) {
		return;
	}

	const dropdownToggles = dialog.querySelectorAll( '.dropdown-toggle' );

	dropdownToggles.forEach( ( toggle ) => {
		// Prevent Bootstrap's floating Popper dropdown inside the mobile dialog
		toggle.removeAttribute( 'data-bs-toggle' );

		toggle.addEventListener( 'click', ( e ) => {
			e.preventDefault();
			e.stopPropagation();

			const subMenu = toggle.nextElementSibling;
			if (
				! subMenu ||
				! subMenu.classList.contains( 'dropdown-menu' )
			) {
				return;
			}

			const isExpanded =
				toggle.getAttribute( 'aria-expanded' ) === 'true';

			// Close other open submenus in the drawer
			dialog
				.querySelectorAll( '.dropdown-menu.show' )
				.forEach( ( openMenu ) => {
					if ( openMenu !== subMenu ) {
						openMenu.classList.remove(
							'show',
							'position-static',
							'border-0',
							'ps-3'
						);
						const prevToggle = openMenu.previousElementSibling;
						if ( prevToggle ) {
							prevToggle.setAttribute( 'aria-expanded', 'false' );
						}
					}
				} );

			// Toggle current submenu inline
			toggle.setAttribute( 'aria-expanded', String( ! isExpanded ) );
			subMenu.classList.toggle( 'show', ! isExpanded );
			subMenu.classList.toggle( 'position-static', ! isExpanded );
			subMenu.classList.toggle( 'border-0', ! isExpanded );
			subMenu.classList.toggle( 'ps-3', ! isExpanded );
		} );
	} );

	// Reset all open submenus when the dialog closes
	dialog.addEventListener( 'close', () => {
		dialog
			.querySelectorAll( '.dropdown-menu.show' )
			.forEach( ( openMenu ) => {
				openMenu.classList.remove(
					'show',
					'position-static',
					'border-0',
					'ps-3'
				);
			} );
		dropdownToggles.forEach( ( toggle ) => {
			toggle.setAttribute( 'aria-expanded', 'false' );
		} );
	} );
} );
