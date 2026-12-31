/* Regina's Reel: the map, tick lists and the pause button. */
(function () {
	'use strict';
	document.documentElement.classList.add('js');

	// Menu button on phones and small screens.
	var menuBtn = document.querySelector('.menu-btn');
	if (menuBtn) {
		var top = menuBtn.parentNode;
		var menu = function (on) { top.classList.toggle('menu-open', on); menuBtn.setAttribute('aria-expanded', on ? 'true' : 'false'); };
		menuBtn.addEventListener('click', function () { menu(!top.classList.contains('menu-open')); });
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && top.classList.contains('menu-open') && !top.querySelector('.has-drop.is-open')) { menu(false); menuBtn.focus(); }
		});
	}

	// Destinations menu: the arrow opens it on phones and with a keyboard.
	var dropBtn = document.querySelector('.drop-btn');
	if (dropBtn) {
		var item = dropBtn.parentNode;
		var show = function (on) { item.classList.toggle('is-open', on); dropBtn.setAttribute('aria-expanded', on ? 'true' : 'false'); };
		dropBtn.addEventListener('click', function () { show(!item.classList.contains('is-open')); });
		if (matchMedia('(hover: hover) and (min-width: 1181px)').matches) {
			var wait;
			item.addEventListener('mouseenter', function () { clearTimeout(wait); show(true); });
			item.addEventListener('mouseleave', function () { wait = setTimeout(function () { show(false); }, 180); });
		}
		document.addEventListener('click', function (e) { if (!item.contains(e.target)) { show(false); } });
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape' && item.classList.contains('is-open')) { show(false); dropBtn.focus(); }
		});
		item.addEventListener('focusout', function (e) { if (e.relatedTarget && !item.contains(e.relatedTarget)) { show(false); } });
	}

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
		// Point at any country to see its name on label tape.
		var globe = map.querySelector('.globe');
		var tip = map.querySelector('.tip');
		if (globe && tip) {
			var nudge = [0, -0.03, 0.02, -0.015, 0.035, 0, -0.035, 0.015, 0.03, -0.02, 0, 0.025];
			var named = '';
			var bye;
			var hide = function () { tip.hidden = true; named = ''; };
			var label = function (e) {
				var el = e.target.closest('[data-n]');
				clearTimeout(bye);
				if (!el) { hide(); return; }
				var name = el.getAttribute('data-n');
				if (name !== named) {
					named = name;
					tip.textContent = '';
					tip.className = 'tip tape' + (el.classList.contains('b') ? '' : ' o');
					var n = 0;
					Array.from(name.toUpperCase()).forEach(function (ch) {
						var i = document.createElement('i');
						i.style.top = nudge[(n * 5) % 12] + 'em';
						i.textContent = ch === ' ' ? '\u00a0' : ch;
						if (ch !== ' ') { n++; }
						tip.appendChild(i);
					});
				}
				tip.hidden = false;
				var box = globe.getBoundingClientRect();
				var half = tip.offsetWidth / 2;
				var x = Math.max(half, Math.min(box.width - half, e.clientX - box.left));
				var y = e.clientY - box.top;
				tip.style.left = x + 'px';
				tip.style.top = (y < 60 ? y + 26 : y - 50) + 'px';
				if (e.pointerType === 'touch') { bye = setTimeout(hide, 1800); }
			};
			globe.addEventListener('pointermove', label);
			globe.addEventListener('pointerdown', label);
			globe.addEventListener('pointerleave', function (e) { if (e.pointerType !== 'touch') { hide(); } });
			// Point at a name on the wish list and it lights up on the map.
			map.querySelectorAll('.wishes li').forEach(function (li) {
				var on = function (yes) { globe.querySelectorAll('[data-w="' + li.getAttribute('data-w') + '"]').forEach(function (el) { el.classList.toggle('lit', yes); }); };
				li.addEventListener('pointerenter', function () { on(true); });
				li.addEventListener('pointerleave', function () { on(false); });
			});
		}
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
