/**
 * AutoJobs Pro — front-end behaviour (vanilla JS only), static build.
 * Theme toggle, drawer, sticky header, client-side filtering + load more,
 * search results, apply gate, copy/share, contact form and job alerts.
 */
( function () {
	'use strict';

	var config = window.AutoJobs || {};
	var strings = config.strings || {};
	var root = document.documentElement;

	function query( selector, scope ) {
		return ( scope || document ).querySelector( selector );
	}

	function queryAll( selector, scope ) {
		return Array.prototype.slice.call( ( scope || document ).querySelectorAll( selector ) );
	}

	function format( template ) {
		var args = Array.prototype.slice.call( arguments, 1 );
		var index = 0;

		return String( template || '' ).replace( /%(\d+)\$s|%s/g, function ( match, position ) {
			if ( position ) {
				return String( args[ parseInt( position, 10 ) - 1 ] ?? '' );
			}
			return String( args[ index++ ] ?? '' );
		} );
	}

	function number( value ) {
		return Number( value ).toLocaleString( 'en-US' );
	}

	function debounce( fn, wait ) {
		var timer = null;

		return function () {
			var args = arguments;
			window.clearTimeout( timer );
			timer = window.setTimeout( function () {
				fn.apply( null, args );
			}, wait );
		};
	}

	function normalizeAr( text ) {
		return String( text || '' )
			.replace( /[\u064B-\u0652\u0670\u0653-\u0655\u0640]/g, '' )
			.replace( /[\u0623\u0625\u0622\u0671\u0672\u0673]/g, '\u0627' )
			.replace( /\u0649/g, '\u064A' )
			.replace( /\u0629/g, '\u0647' )
			.toLowerCase()
			.replace( /[^\p{L}\p{N}\s\u0621-\u064A]+/gu, ' ' )
			.replace( /\s+/g, ' ' )
			.trim();
	}

	function postJson( url, data ) {
		return fetch( url, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify( data )
		} ).then( function ( response ) {
			return response.json().catch( function () {
				return { success: response.ok };
			} );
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
	 * Client-side filtering + load more (static build, no AJAX)
	 * ---------------------------------------------------------------- */
	function initFilter() {
		var form = query( '[data-autojobs-filter]' );
		var results = query( '[data-autojobs-results]' );

		if ( ! form || ! results ) {
			return;
		}

		var cards = queryAll( '[data-filter-card]', results );
		var empty = query( '[data-autojobs-empty]', results );
		var countEl = query( '[data-autojobs-count]' );
		var resetBtn = query( '[data-autojobs-reset]', form );
		var moreBtn = query( '[data-autojobs-more]' );
		var moreLabel = moreBtn ? query( '[data-autojobs-more-label]', moreBtn ) : null;
		var perPage = parseInt( config.perPage, 10 ) || 12;
		var page = 1;
		var matched = cards.slice();

		if ( ! cards.length ) {
			return;
		}

		form.setAttribute( 'novalidate', 'novalidate' );

		/* Prefill from the query string (/jobs/?s=company, ?job_category=…). */
		(function prefill() {
			var params = new URLSearchParams( window.location.search );

			queryAll( 'input, select', form ).forEach( function ( field ) {
				if ( ! field.name || field.name === 'autojobs_live' ) {
					return;
				}

				var value = params.get( field.name ) || params.get( field.name === 's' ? 'q' : field.name );

				if ( value ) {
					field.value = value;
				}
			} );
		})();

		function state() {
			var data = new FormData( form );

			return {
				keyword: normalizeAr( String( data.get( 's' ) || '' ).trim() ),
				job_category: String( data.get( 'job_category' ) || '' ),
				job_location: String( data.get( 'job_location' ) || '' ),
				job_type: String( data.get( 'job_type' ) || '' ),
				remote: data.get( 'remote' ) === '1',
				sort: String( data.get( 'sort' ) || 'newest' )
			};
		}

		function hasFilters() {
			var current = state();

			return Boolean(
				current.keyword ||
				current.job_category ||
				current.job_location ||
				current.job_type ||
				current.remote ||
				current.sort !== 'newest'
			);
		}

		function matches( card, current ) {
			if ( current.job_category && card.getAttribute( 'data-category' ) !== current.job_category ) {
				return false;
			}

			if ( current.job_location && card.getAttribute( 'data-location' ) !== current.job_location ) {
				return false;
			}

			if ( current.job_type && card.getAttribute( 'data-type' ) !== current.job_type ) {
				return false;
			}

			if ( current.remote && card.getAttribute( 'data-remote' ) !== '1' ) {
				return false;
			}

			if ( current.keyword ) {
				var haystack = normalizeAr( card.getAttribute( 'data-keyword' ) || '' );

				if ( haystack.indexOf( current.keyword ) === -1 ) {
					return false;
				}
			}

			return true;
		}

		/* Newest / oldest ordering for aggregator cards (client-side). */
		function applySort( list, sort ) {
			if ( sort === 'newest' ) {
				return list;
			}

			return list.slice().sort( function ( a, b ) {
				var ta = Date.parse( a.getAttribute( 'data-published' ) || '' ) || 0;
				var tb = Date.parse( b.getAttribute( 'data-published' ) || '' ) || 0;
				return sort === 'oldest' ? ta - tb : tb - ta;
			} );
		}

		function render() {
			var visible = 0;

			matched.forEach( function ( card, index ) {
				var show = index < page * perPage;

				card.style.display = show ? '' : 'none';

				if ( show ) {
					visible += 1;
				}
			} );

			cards.forEach( function ( card ) {
				if ( matched.indexOf( card ) === -1 ) {
					card.style.display = 'none';
				}
			} );

			if ( empty ) {
				empty.hidden = matched.length > 0;
			}

			if ( countEl ) {
				countEl.textContent = format(
					strings.showingXOfY || '%1$s of %2$s',
					number( visible ),
					number( matched.length )
				);
			}

			if ( moreBtn ) {
				var max = parseInt( moreBtn.getAttribute( 'data-max' ), 10 ) || 1;

				moreBtn.hidden = visible >= matched.length || page >= max;
				moreBtn.disabled = false;

				if ( moreLabel ) {
					moreLabel.textContent = strings.loadMore || 'Load more';
				}
			}

			if ( resetBtn ) {
				resetBtn.hidden = ! hasFilters();
			}
		}

		function run() {
			var current = state();

			matched = cards.filter( function ( card ) {
				return matches( card, current );
			} );

			matched = applySort( matched, current.sort );
			/* Keep the DOM order in sync so load-more reveals the sorted list. */
			matched.forEach( function ( card ) {
				results.appendChild( card );
			} );

			page = 1;
			render();
		}

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();
			run();
		} );

		queryAll( 'select', form ).forEach( function ( select ) {
			select.addEventListener( 'change', run );
		} );

		queryAll( 'input[type="checkbox"]', form ).forEach( function ( checkbox ) {
			checkbox.addEventListener( 'change', run );
		} );

		var keyword = query( 'input[name="s"]', form );

		if ( keyword ) {
			keyword.addEventListener( 'input', debounce( run, 350 ) );
		}

		if ( resetBtn ) {
			resetBtn.addEventListener( 'click', function () {
				form.reset();
				run();
			} );
		}

		results.addEventListener( 'click', function ( event ) {
			if ( event.target.closest( '[data-autojobs-reset-inline]' ) ) {
				form.reset();
				run();
			}
		} );

		if ( moreBtn ) {
			moreBtn.addEventListener( 'click', function () {
				if ( moreBtn.hidden ) {
					return;
				}

				moreBtn.disabled = true;
				page += 1;
				render();
			} );
		}

		run();
	}

	/* ---------------------------------------------------------------- *
	 * Search results page (?q=)
	 * ---------------------------------------------------------------- */
	function initSearch() {
		var jobsGrid = query( '[data-autojobs-search-jobs]' );

		if ( ! jobsGrid ) {
			return;
		}

		var postsGrid = query( '[data-autojobs-search-posts]' );
		var postsSection = query( '[data-autojobs-search-posts-section]' );
		var summary = query( '[data-autojobs-search-summary]' );
		var jobsEmpty = query( '[data-autojobs-search-jobs-empty]' );
		var postsEmpty = query( '[data-autojobs-search-posts-empty]' );
		var params = new URLSearchParams( window.location.search );
		var term = String( params.get( 'q' ) || params.get( 's' ) || '' ).trim();
		var keyword = normalizeAr( term );
		var jobLimit = 9;
		var postLimit = 6;

		queryAll( 'input[type="search"]' ).forEach( function ( input ) {
			if ( input.name === 'q' || input.name === 's' ) {
				input.value = term;
			}
		} );

		if ( ! keyword ) {
			// No query — show everything with the default summary text.
			if ( postsSection ) {
				postsSection.hidden = false;
			}

			return;
		}

		function filterGrid( grid, limit ) {
			var shown = 0;

			if ( ! grid ) {
				return 0;
			}

			queryAll( '[data-filter-card]', grid ).forEach( function ( card ) {
				var haystack = normalizeAr( card.getAttribute( 'data-keyword' ) || '' );
				var hit = haystack.indexOf( keyword ) !== -1 && shown < limit;

				card.style.display = hit ? '' : 'none';

				if ( hit ) {
					shown += 1;
				}
			} );

			return shown;
		}

		var jobsShown = filterGrid( jobsGrid, jobLimit );
		var postsShown = filterGrid( postsGrid, postLimit );

		if ( jobsEmpty ) {
			jobsEmpty.hidden = jobsShown > 0;
		}

		if ( postsEmpty ) {
			postsEmpty.hidden = postsShown > 0;
		}

		if ( postsGrid ) {
			postsGrid.hidden = postsShown === 0;
		}

		if ( summary ) {
			summary.textContent = strings.searchFound
				? format( strings.searchFound, number( jobsShown + postsShown ), term )
				: term;
		}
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
			return navigator.clipboard.writeText( text ).catch( function () {
				// Permission/focus denied — fall back to execCommand.
				return copyTextLegacy( text );
			} );
		}

		return copyTextLegacy( text );
	}

	function copyTextLegacy( text ) {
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
	 * Contact form → /api/contact
	 * ---------------------------------------------------------------- */
	function initContact() {
		var form = query( '[data-autojobs-contact]' );

		if ( ! form ) {
			return;
		}

		var status = query( '.autojobs-contact-form__status', form );
		var submit = query( 'button[type="submit"]', form );

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			if ( typeof form.reportValidity === 'function' && ! form.reportValidity() ) {
				return;
			}

			var payload = {};

			new FormData( form ).forEach( function ( value, key ) {
				payload[ key ] = value;
			} );

			payload.lang = config.lang || 'ar';

			if ( submit ) {
				submit.disabled = true;
			}

			if ( status ) {
				status.className = 'autojobs-contact-form__status';
				status.textContent = strings.sending || 'Sending…';
			}

			postJson( '/api/contact', payload )
				.then( function ( data ) {
					if ( data && data.mailto ) {
						// No webhook configured on the server: fall back to the
						// visitor's own mail app with the message pre-filled.
						if ( status ) {
							status.className = 'autojobs-contact-form__status is-success';
							status.textContent = data.message || strings.contactSuccess || 'OK';
						}

						window.location.href = data.mailto;
						return;
					}

					if ( ! status ) {
						return;
					}

					if ( data && data.success ) {
						status.className = 'autojobs-contact-form__status is-success';
						status.textContent = data.message || strings.contactSuccess || 'OK';
						form.reset();
					} else {
						status.className = 'autojobs-contact-form__status is-error';
						status.textContent = ( data && data.message ) || strings.sendError;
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
	 * Job alerts newsletter → /api/subscribe
	 * ---------------------------------------------------------------- */
	function initAlerts() {
		queryAll( '[data-autojobs-alerts]' ).forEach( function ( form ) {
			var status = query( '.autojobs-alerts-form__status', form );
			var submit = query( 'button[type="submit"]', form );
			var label = query( '[data-autojobs-alert-label]', form );
			var input = query( 'input[name="email"]', form );

			form.addEventListener( 'submit', function ( event ) {
				event.preventDefault();

				if ( ! input || ! input.value || input.validity && ! input.validity.valid ) {
					if ( status ) {
						status.className = 'autojobs-alerts-form__status is-error';
						status.textContent = strings.invalidEmail || 'Please enter a valid email.';
					}
					return;
				}

				if ( submit ) {
					submit.disabled = true;
				}

				if ( label ) {
					label.textContent = strings.subscribing || 'Subscribing…';
				}

				postJson( '/api/subscribe', { email: input.value } )
					.then( function ( data ) {
						if ( ! status ) {
							return;
						}

						if ( data && data.success ) {
							status.className = 'autojobs-alerts-form__status is-success';
							status.textContent = data.message || strings.subscribed;
							form.reset();
						} else {
							status.className = 'autojobs-alerts-form__status is-error';
							status.textContent = ( data && data.message ) || strings.subscribeError;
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

	/* ---------------------------------------------------------------- *
	 * Cookie notice
	 * ---------------------------------------------------------------- */
	function initCookieNotice() {
		var notice = query( '[data-autojobs-cookie]' );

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

		var button = query( '[data-autojobs-cookie-accept]', notice );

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
		initSearch();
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