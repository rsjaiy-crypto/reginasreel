/* Regina's Reel: the map, tick lists and the pause button. */
(function () {
	'use strict';
	document.documentElement.classList.add('js');

	// Remember things between visits when the browser allows it.
	var store = {
		get: function (k) { try { return JSON.parse(localStorage.getItem(k)) || {}; } catch (e) { return {}; } },
		set: function (k, v) { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) { /* private window */ } }
	};

	// The map: show one country at a time.
	var map = document.querySelector('.map');
	if (map) {
		var pick = function (id, move) {
			var panel = document.getElementById(id);
			if (!panel || !panel.classList.contains('country')) { return; }
			map.querySelectorAll('.is-on').forEach(function (el) { el.classList.remove('is-on'); el.removeAttribute('aria-current'); });
			map.querySelectorAll('[data-c="' + id + '"]').forEach(function (el) {
				el.classList.add('is-on');
				if (el.tagName === 'A') { el.setAttribute('aria-current', 'true'); }
			});
			var pin = map.querySelector('.pin');
			var at = map.querySelector('.names [data-c="' + id + '"]');
			if (pin && at) {
				pin.style.cssText = at.getAttribute('data-at');
				pin.classList.remove('drop');
				pin.getBoundingClientRect(); // Lets the drop play again.
				pin.classList.add('drop');
			}
			var img = panel.querySelector('image[data-href]');
			if (img) { img.setAttribute('href', img.getAttribute('data-href')); img.removeAttribute('data-href'); }
			panel.classList.add('is-on');
			if (move) {
				panel.focus({ preventScroll: true });
				panel.scrollIntoView({ block: 'nearest', behavior: matchMedia('(prefers-reduced-motion: reduce)').matches ? 'auto' : 'smooth' });
			}
		};
		map.addEventListener('click', function (e) {
			var el = e.target.closest('[data-c]');
			if (!el) { return; }
			e.preventDefault();
			var id = el.getAttribute('data-c');
			pick(id, true);
			history.replaceState(null, '', '#' + id);
		});
		if (location.hash.length > 1) { pick(decodeURIComponent(location.hash.slice(1)), false); }
	}

	// Pause the reel.
	document.querySelectorAll('.js-pause').forEach(function (b) {
		b.addEventListener('click', function () {
			var off = document.body.classList.toggle('paused');
			b.textContent = b.getAttribute(off ? 'data-play' : 'data-pause');
		});
	});

	// Lists to tick off, remembered on this device.
	var list = document.querySelector('.words.is-list');
	if (list) {
		var key = 'rr-list-' + list.getAttribute('data-post');
		var done = store.get(key);
		var boxes = [];
		list.querySelectorAll('ul').forEach(function (ul) {
			if (ul.closest('.tip') || ul.querySelector('ul') || ul.className.match(/social|share/)) { return; }
			ul.classList.add('ticks');
			Array.prototype.forEach.call(ul.children, function (li) {
				var name = li.textContent.trim();
				var label = document.createElement('label');
				var box = document.createElement('input');
				var words = document.createElement('span');
				box.type = 'checkbox';
				box.checked = !!done[name];
				while (li.firstChild) { words.appendChild(li.firstChild); }
				label.append(box, words);
				li.appendChild(label);
				box.addEventListener('change', function () {
					if (box.checked) { done[name] = 1; } else { delete done[name]; }
					store.set(key, done);
				});
				boxes.push(box);
			});
		});
		if (boxes.length) {
			var clear = document.createElement('button');
			clear.type = 'button';
			clear.className = 'untick';
			clear.textContent = 'Untick everything';
			clear.addEventListener('click', function () {
				boxes.forEach(function (b) { b.checked = false; });
				done = {};
				store.set(key, done);
			});
			list.appendChild(clear);
		}
	}

	// After a form is sent, take people to the thank you.
	var sent = document.querySelector('#sent, .signup__done');
	if (sent && /[?&]sent=/.test(location.search)) { sent.focus(); }
})();
