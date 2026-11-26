/**
 * AutoJobs Pro — front-end behaviour (vanilla JS only).
 * Theme toggle, drawer, live AJAX filtering, load more, apply gate,
 * copy/share, contact form and job alerts.
 */
( function () {
	'use strict';

	var config = window.AutoJobs || {};
	var strings = config.i18n || {};
	var root = document.documentElement;

	function query( selector, scope ) {
		return ( scope || document ).querySelector( selector );
	}

	function queryAll( selector, scope ) {
		return Array.prototype.slice.call( ( scope || document ).querySelectorAll( selector ) );
	}

	function post( body ) {
		return fetch( config.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
			},
			body: body.toString()
		} ).then( function ( response ) {
			return response.json();
		} );
	}

	/* ---------------------------------------------------------------- *
	 * Colour scheme
	 * ---------------------------------------------------------------- */
	function initTheme() {
		var toggles = queryAll( '[data-autojobs-theme-toggle]' );

		if ( ! toggles.length ) {
			return;
		}

		function sync( theme ) {
			toggles.forEach( function ( button ) {
				button.setAttribute( 'aria-pressed', theme === 'dark' ? 'true' : 'false' );
			} );
		}

		sync( root.getAttribute( 'data-theme' ) === 'dark' ? 'dark' : 'light' );

		toggles.forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				var next = root.getAttribute( 'data-theme' ) === 'dark' ? 'light' : 'dark';

				if ( next === 'dark' ) {
					root.setAttribute( 'data-theme', 'dark' );
				} else {
					root.removeAttribute( 'data-theme' );
				}

				try {
					localStorage.setItem( 'autojobs-theme', next );
				} catch ( error ) {
					/* Storage may be disabled; the theme still applies to this page. */
				}

				sync( next );
			} );
		} );
	}

	/* ---------------------------------------------------------------- *
	 * Sticky header state
	 * ---------------------------------------------------------------- */
	function initHeader() {
		var header = query( '#autojobs-header' );

		if ( ! header ) {
			return;
		}

		var ticking = false;

		function update() {
			header.classList.toggle( 'is-scrolled', window.scrollY > 8 );
			ticking = false;
		}

		window.addEventListener(
			'scroll',
			function () {
				if ( ! ticking ) {
					window.requestAnimationFrame( update );
					ticking = true;
				}
			},
			{ passive: true }
		);

		update();
	}

	/* ---------------------------------------------------------------- *
	 * Mobile drawer
	 * ---------------------------------------------------------------- */
	function initDrawer() {
		var drawer = query( '#autojobs-drawer' );

		if ( ! drawer ) {
			return;
		}

		var overlay = query( '[data-autojobs-overlay]' );
		var openers = queryAll( '[data-autojobs-menu-open]' );
		var closers = queryAll( '[data-autojobs-menu-close]' );
		var lastFocus = null;

		function open() {
			lastFocus = document.activeElement;
			drawer.classList.add( 'is-open' );
			drawer.setAttribute( 'aria-hidden', 'false' );
			document.body.classList.add( 'autojobs-no-scroll' );

			if ( overlay ) {
				overlay.classList.add( 'is-open' );
			}

			openers.forEach( function ( button ) {
				button.setAttribute( 'aria-expanded', 'true' );
			} );

			var first = drawer.querySelector( 'a, button' );

			if ( first ) {
				first.focus();
			}
		}

		function close() {
			drawer.classList.remove( 'is-open' );
			drawer.setAttribute( 'aria-hidden', 'true' );
			document.body.classList.remove( 'autojobs-no-scroll' );

			if ( overlay ) {
				overlay.classList.remove( 'is-open' );
			}

			openers.forEach( function ( button ) {
				button.setAttribute( 'aria-expanded', 'false' );
			} );

			if ( lastFocus && typeof lastFocus.focus === 'function' ) {
				lastFocus.focus();
			}
		}

		openers.forEach( function ( button ) {
			button.addEventListener( 'click', open );
		} );

		closers.forEach( function ( button ) {
			button.addEventListener( 'click', close );
		} );

		if ( overlay ) {
			overlay.addEventListener( 'click', close );
		}

		document.addEventListener( 'keydown', function ( event ) {
			if ( event.key === 'Escape' && drawer.classList.contains( 'is-open' ) ) {
				close();
			}
		} );

		drawer.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( 'a' ) ) {
				close();
			}
		} );
	}

	/* ---------------------------------------------------------------- *
	 * Live filtering + load more
	 * ---------------------------------------------------------------- */
	function initFilter() {
		var form = query( '[data-autojobs-filter]' );
		var results = query( '[data-autojobs-results]' );

		if ( ! form || ! results || ! config.ajaxUrl ) {
			return;
		}

		var countEl = query( '[data-autojobs-count]' );
		var resetBtn = query( '[data-autojobs-reset]', form );
		var moreBtn = query( '[data-autojobs-more]' );
		var moreLabel = moreBtn ? query( '[data-autojobs-more-label]', moreBtn ) : null;
		var controller = null;
		var requestId = 0;
		var currentPage = 1;
		var typeTimer = null;

		form.setAttribute( 'novalidate', 'novalidate' );

		function buildBody( page ) {
			var data = new FormData( form );
			var body = new URLSearchParams();

			body.set( 'action', 'autojobs_filter_jobs' );
			body.set( 'keyword', data.get( 's' ) || '' );
			body.set( 'job_category', data.get( 'job_category' ) || '' );
			body.set( 'job_location', data.get( 'job_location' ) || '' );
			body.set( 'job_type', data.get( 'job_type' ) || '' );
			body.set( 'paged', String( page ) );

			return body;
		}

		function hasFilters() {
			var found = false;

			queryAll( 'input, select', form ).forEach( function ( field ) {
				if ( field.name && field.name !== 'autojobs_live' && field.value ) {
					found = true;
				}
			} );

			return found;
		}

		function updateReset() {
			if ( resetBtn ) {
				resetBtn.hidden = ! hasFilters();
			}
		}

		function updateMore( maxPages, page ) {
			if ( ! moreBtn ) {
				return;
			}

			moreBtn.hidden = maxPages <= page;
			moreBtn.setAttribute( 'data-paged', String( page ) );
			moreBtn.disabled = false;

			if ( moreLabel ) {
				moreLabel.textContent = strings.loadMore || 'Load more';
			}
		}

		function run( page, append ) {
			var id = ++requestId;

			if ( controller ) {
				controller.abort();
			}

			controller = typeof AbortController !== 'undefined' ? new AbortController() : null;

			form.classList.add( 'is-loading' );

			var options = {
				method: 'POST',
				credentials: 'same-origin',
				headers: {
					'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'
				},
				body: buildBody( page ).toString()
			};

			if ( controller ) {
				options.signal = controller.signal;
			}

			fetch( config.ajaxUrl, options )
				.then( function ( response ) {
					return response.json();
				} )
				.then( function ( payload ) {
					if ( id !== requestId || ! payload || ! payload.success ) {
						return;
					}

					var data = payload.data;

					if ( append ) {
						results.insertAdjacentHTML( 'beforeend', data.html );
					} else {
						results.innerHTML = data.html;
					}

					currentPage = page;

					if ( countEl && data.countText ) {
						countEl.textContent = data.countText;
					}

					updateMore( data.maxPages, page );
					updateReset();
				} )
				.catch( function ( error ) {
					if ( error && error.name === 'AbortError' ) {
						return;
					}

					if ( countEl ) {
						countEl.textContent = strings.error || 'Error';
					}
				} )
				.finally( function () {
					if ( id === requestId ) {
						form.classList.remove( 'is-loading' );
					}
				} );
		}

		function reloadNow() {
			run( 1, false );
		}

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();
			reloadNow();
		} );

		queryAll( 'select', form ).forEach( function ( select ) {
			select.addEventListener( 'change', reloadNow );
		} );

		var keyword = query( 'input[name="s"]', form );

		if ( keyword ) {
			keyword.addEventListener( 'input', function () {
				window.clearTimeout( typeTimer );
				typeTimer = window.setTimeout( reloadNow, 350 );
			} );
		}

		if ( resetBtn ) {
			resetBtn.addEventListener( 'click', function () {
				form.reset();
				reloadNow();
			} );
		}

		results.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( '[data-autojobs-reset-inline]' ) ) {
				form.reset();
				reloadNow();
			}
		} );

		if ( moreBtn ) {
			moreBtn.addEventListener( 'click', function () {
				if ( moreBtn.hidden ) {
					return;
				}

				moreBtn.disabled = true;

				if ( moreLabel ) {
					moreLabel.textContent = strings.loading || strings.sending || '…';
				}

				run( currentPage + 1, true );
			} );
		}

		updateReset();
	}

	/* ---------------------------------------------------------------- *
	 * Apply gate (countdown before revealing the application link)
	 * ---------------------------------------------------------------- */
	function initApplyGate() {
		queryAll( '[data-autojobs-apply]' ).forEach( function ( box ) {
			var start = query( '[data-autojobs-apply-start]', box );
			var reveal = query( '[data-autojobs-apply-final]', box );
			var status = query( '[data-autojobs-apply-status]', box );
			var hint = query( '[data-autojobs-apply-hint]', box );

			if ( ! start || ! reveal ) {
				return;
			}

			start.addEventListener( 'click', function () {
				start.hidden = true;

				if ( box.getAttribute( 'data-gate' ) !== '1' ) {
					reveal.hidden = false;
					reveal.focus();
					return;
				}

				var seconds = parseInt( box.getAttribute( 'data-seconds' ), 10 ) || 20;
				var preparing = box.getAttribute( 'data-preparing' ) || 'Preparing…';

				if ( hint ) {
					hint.hidden = true;
				}

				function tick() {
					if ( status ) {
						status.textContent = preparing + ' ' + seconds;
					}

					seconds -= 1;

					if ( seconds <= 0 ) {
						window.clearInterval( timer );

						if ( status ) {
							status.textContent = '';
						}

						reveal.hidden = false;
						reveal.focus();
					}
				}

				var timer = window.setInterval( tick, 1000 );
				tick();
			} );
		} );
	}

	/* ---------------------------------------------------------------- *
	 * Copy to clipboard
	 * ---------------------------------------------------------------- */
	function copyText( text ) {
		if ( navigator.clipboard && window.isSecureContext ) {
			return navigator.clipboard.writeText( text );
		}

		return new Promise( function ( resolve, reject ) {
			var area = document.createElement( 'textarea' );
			area.value = text;
			area.setAttribute( 'readonly', '' );
			area.style.position = 'fixed';
			area.style.opacity = '0';
			document.body.appendChild( area );
			area.select();

			try {
				document.execCommand( 'copy' );
				resolve();
			} catch ( error ) {
				reject( error );
			} finally {
				document.body.removeChild( area );
			}
		} );
	}

	function initCopy() {
		document.addEventListener( 'click', function ( event ) {
			var button = event.target.closest( '[data-autojobs-copy]' );

			if ( ! button ) {
				return;
			}

			event.preventDefault();

			copyText( button.getAttribute( 'data-autojobs-copy' ) || window.location.href ).then( function () {
				var label = button.querySelector( '[data-autojobs-copy-label]' );
				var original = label ? label.textContent : '';

				button.classList.add( 'is-copied' );

				if ( label ) {
					label.textContent = strings.copied || 'Copied!';
				}

				window.setTimeout( function () {
					button.classList.remove( 'is-copied' );

					if ( label ) {
						label.textContent = original;
					}
				}, 2000 );
			} );
		} );
	}

	/* ---------------------------------------------------------------- *
	 * Native share sheet
	 * ---------------------------------------------------------------- */
	function initNativeShare() {
		var button = query( '[data-autojobs-native-share]' );

		if ( ! button || ! navigator.share ) {
			return;
		}

		button.hidden = false;

		button.addEventListener( 'click', function () {
			navigator.share( {
				title: button.getAttribute( 'data-title' ) || document.title,
				url: button.getAttribute( 'data-url' ) || window.location.href
			} ).catch( function () {
				/* The user dismissed the share sheet. */
			} );
		} );
	}

	/* ---------------------------------------------------------------- *
	 * Contact form
	 * ---------------------------------------------------------------- */
	function initContact() {
		var form = query( '[data-autojobs-contact]' );

		if ( ! form || ! config.ajaxUrl ) {
			return;
		}

		var status = query( '.autojobs-contact-form__status', form );
		var submit = query( 'button[type="submit"]', form );

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			if ( typeof form.reportValidity === 'function' && ! form.reportValidity() ) {
				return;
			}

			var body = new URLSearchParams( new FormData( form ) );
			body.set( 'action', 'autojobs_contact' );

			if ( submit ) {
				submit.disabled = true;
			}

			if ( status ) {
				status.className = 'autojobs-contact-form__status';
				status.textContent = strings.sending || 'Sending…';
			}

			post( body )
				.then( function ( payload ) {
					if ( ! status ) {
						return;
					}

					if ( payload && payload.success ) {
						status.className = 'autojobs-contact-form__status is-success';
						status.textContent = payload.data.message;
						form.reset();
					} else {
						status.className = 'autojobs-contact-form__status is-error';
						status.textContent = ( payload && payload.data && payload.data.message ) || strings.sendError;
					}
				} )
				.catch( function () {
					if ( status ) {
						status.className = 'autojobs-contact-form__status is-error';
						status.textContent = strings.sendError;
					}
				} )
				.finally( function () {
					if ( submit ) {
						submit.disabled = false;
					}
				} );
		} );
	}

	/* ---------------------------------------------------------------- *
	 * Job alerts newsletter
	 * ---------------------------------------------------------------- */
	function initAlerts() {
		queryAll( '[data-autojobs-alerts]' ).forEach( function ( form ) {
			if ( ! config.ajaxUrl ) {
				return;
			}

			var status = query( '.autojobs-alerts-form__status', form );
			var submit = query( 'button[type="submit"]', form );
			var label = query( '[data-autojobs-alert-label]', form );
			var input = query( 'input[name="email"]', form );

			form.addEventListener( 'submit', function ( event ) {
				event.preventDefault();

				if ( ! input || ! input.value ) {
					if ( status ) {
						status.className = 'autojobs-alerts-form__status is-error';
						status.textContent = strings.invalidEmail || 'Please enter a valid email.';
					}
					return;
				}

				var body = new URLSearchParams( new FormData( form ) );
				body.set( 'action', 'autojobs_alerts' );

				if ( submit ) {
					submit.disabled = true;
				}

				if ( label ) {
					label.textContent = strings.subscribing || 'Subscribing…';
				}

				post( body )
					.then( function ( payload ) {
						if ( ! status ) {
							return;
						}

						if ( payload && payload.success ) {
							status.className = 'autojobs-alerts-form__status is-success';
							status.textContent = payload.data.message;
							form.reset();
						} else {
							status.className = 'autojobs-alerts-form__status is-error';
							status.textContent = ( payload && payload.data && payload.data.message ) || strings.subscribeError;
						}
					} )
					.catch( function () {
						if ( status ) {
							status.className = 'autojobs-alerts-form__status is-error';
							status.textContent = strings.subscribeError;
						}
					} )
					.finally( function () {
						if ( submit ) {
							submit.disabled = false;
						}

						if ( label ) {
							label.textContent = strings.subscribe || 'Subscribe';
						}
					} );
			} );
		} );
	}

	/* ---------------------------------------------------------------- *
	 * Back to top
	 * ---------------------------------------------------------------- */
	function initBackToTop() {
		var button = query( '[data-autojobs-to-top]' );

		if ( ! button ) {
			return;
		}

		window.addEventListener(
			'scroll',
			function () {
				button.classList.toggle( 'is-visible', window.scrollY > 480 );
			},
			{ passive: true }
		);

		button.addEventListener( 'click', function () {
			window.scrollTo( { top: 0, behavior: 'smooth' } );
		} );
	}

	function initCookieNotice() {
		var notice = document.querySelector( '[data-autojobs-cookie]' );

		if ( ! notice ) {
			return;
		}

		var key = 'autojobs_cookie_ok';

		try {
			if ( window.localStorage.getItem( key ) ) {
				return;
			}
		} catch ( error ) {}

		notice.hidden = false;

		var button = notice.querySelector( '[data-autojobs-cookie-accept]' );

		if ( button ) {
			button.addEventListener( 'click', function () {
				notice.hidden = true;

				try {
					window.localStorage.setItem( key, '1' );
				} catch ( error ) {}
			} );
		}
	}

	function boot() {
		initTheme();
		initHeader();
		initDrawer();
		initFilter();
		initApplyGate();
		initCopy();
		initNativeShare();
		initContact();
		initAlerts();
		initBackToTop();
		initCookieNotice();
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
}() );
