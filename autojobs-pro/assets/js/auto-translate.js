/**
 * Progressive translation for text that only exists in the other language.
 *
 * Elements marked with data-aj-tr are translated as a whole; the single job
 * body marked with data-aj-post is translated block by block. Any failure
 * leaves the original text untouched.
 */
(function () {
	'use strict';

	var config = window.autojobsTranslate;

	if (!config || !config.endpoint) {
		return;
	}

	var target = config.lang === 'en' ? 'en' : 'ar';
	var arabic = /[\u0600-\u06FF]/;
	var latin = /[A-Za-z]{3,}/;

	function needsTranslation(text) {
		if (target === 'en') {
			return arabic.test(text);
		}

		return latin.test(text) && !arabic.test(text);
	}

	function collect() {
		var items = [];
		var simple = document.querySelectorAll('[data-aj-tr]');

		Array.prototype.forEach.call(simple, function (el) {
			var text = (el.textContent || '').trim();

			if (text && needsTranslation(text)) {
				items.push({ el: el, text: text, postId: 0 });
			}
		});

		var body = document.querySelector('[data-aj-post]');

		if (body) {
			var postId = parseInt(body.getAttribute('data-aj-post'), 10) || 0;
			var blocks = body.querySelectorAll('p, li, h2, h3, h4, blockquote, td, th');

			Array.prototype.forEach.call(blocks, function (el) {
				if (el.children.length) {
					return;
				}

				var text = (el.textContent || '').trim();

				if (text && needsTranslation(text)) {
					items.push({ el: el, text: text, postId: postId });
				}
			});
		}

		return items;
	}

	function send(batch, done) {
		var payload = {
			nonce: config.nonce,
			lang: target,
			postId: batch[0] && batch[0].postId ? batch[0].postId : 0,
			texts: batch.map(function (item) {
				return item.text;
			})
		};

		fetch(config.endpoint, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify(payload)
		})
			.then(function (response) {
				return response.ok ? response.json() : null;
			})
			.then(function (data) {
				if (!data || !data.success || !data.data || !Array.isArray(data.data.texts)) {
					return;
				}

				batch.forEach(function (item, index) {
					var translated = data.data.texts[index];

					if (translated && translated !== item.text) {
						item.el.textContent = translated;

						if (item.el.hasAttribute('title')) {
							item.el.setAttribute('title', translated);
						}
					}
				});
			})
			.catch(function () {})
			.then(done);
	}

	function run() {
		var items = collect();
		var index = 0;

		if (!items.length) {
			return;
		}

		function next() {
			if (index >= items.length) {
				return;
			}

			var batch = items.slice(index, index + 20);
			index += 20;
			send(batch, next);
		}

		next();
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', run);
	} else {
		run();
	}
})();
