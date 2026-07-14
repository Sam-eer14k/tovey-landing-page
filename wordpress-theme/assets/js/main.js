/* Tovey Engineering — front-end interactions */
(function () {
	'use strict';

	/* ---- Mobile nav ---- */
	var navToggle = document.getElementById('navToggle');
	var mainNav = document.getElementById('mainNav');
	if (navToggle && mainNav) {
		navToggle.addEventListener('click', function () {
			mainNav.classList.toggle('open');
		});
		mainNav.querySelectorAll('a').forEach(function (a) {
			a.addEventListener('click', function () {
				mainNav.classList.remove('open');
			});
		});
	}

	/* ---- Reveal on scroll ---- */
	var io = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) {
				e.target.classList.add('in');
				io.unobserve(e.target);
			}
		});
	}, { threshold: 0.14 });
	document.querySelectorAll('.reveal').forEach(function (el) { io.observe(el); });

	/* ---- Count-up stats ---- */
	function fmt(n) { return n >= 1000 ? n.toLocaleString('en-US') : n; }
	var counted = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (!e.isIntersecting) { return; }
			var el = e.target.querySelector('[data-count]');
			if (el && !el.dataset.done) {
				el.dataset.done = 1;
				var target = +el.getAttribute('data-count');
				var unit = el.querySelector('.unit');
				var unitHTML = unit ? unit.outerHTML : '';
				var dur = 1400;
				var t0 = performance.now();
				(function tick(now) {
					var p = Math.min((now - t0) / dur, 1);
					var val = Math.floor(p * target);
					el.innerHTML = fmt(val) + unitHTML;
					if (p < 1) { requestAnimationFrame(tick); }
					else { el.innerHTML = fmt(target) + unitHTML; }
				})(t0);
			}
			counted.unobserve(e.target);
		});
	}, { threshold: 0.4 });
	document.querySelectorAll('.stat').forEach(function (s) { counted.observe(s); });

	/* ---- Capability meters ---- */
	var meters = new IntersectionObserver(function (entries) {
		entries.forEach(function (e) {
			if (e.isIntersecting) {
				var f = e.target;
				f.style.width = f.getAttribute('data-w') + '%';
				meters.unobserve(f);
			}
		});
	}, { threshold: 0.5 });
	document.querySelectorAll('.meter-fill').forEach(function (m) { meters.observe(m); });

	/* ---- Scroll-top + active nav ---- */
	var scrollTop = document.getElementById('scrollTop');
	var sections = ['home', 'about', 'capabilities', 'applications', 'contact']
		.map(function (id) { return document.getElementById(id); });
	var navLinks = document.querySelectorAll('.main-nav a');
	window.addEventListener('scroll', function () {
		if (scrollTop) { scrollTop.classList.toggle('show', window.scrollY > 500); }
		var pos = window.scrollY + 140, cur = 'home';
		sections.forEach(function (s) { if (s && s.offsetTop <= pos) { cur = s.id; } });
		navLinks.forEach(function (a) {
			a.classList.toggle('active', a.getAttribute('href') === '#' + cur);
		});
	});
	if (scrollTop) {
		scrollTop.addEventListener('click', function () {
			window.scrollTo({ top: 0, behavior: 'smooth' });
		});
	}
})();

/* ---- Quote form (demo handler) ---- */
function handleSubmit(ev) {
	ev.preventDefault();
	var note = document.getElementById('formNote');
	if (note) {
		note.textContent = 'Thanks. Your request is in, and an engineer will reply within one business day.';
		note.style.color = '#FF6B60';
	}
	ev.target.reset();
	return false;
}

/* ---- What We Build : expanding panels (hover / click / keyboard) ---- */
(function () {
	'use strict';
	var rig = document.getElementById('buildRig');
	if (!rig) { return; }
	var fine = window.matchMedia('(hover:hover) and (pointer:fine)').matches;
	var panels = [].slice.call(rig.querySelectorAll('.build-panel'));
	function open(i) {
		panels.forEach(function (p, k) {
			var on = k === i;
			p.classList.toggle('on', on);
			p.setAttribute('aria-selected', on ? 'true' : 'false');
		});
	}
	panels.forEach(function (p, i) {
		if (fine) { p.addEventListener('mouseenter', function () { open(i); }); }
		p.addEventListener('click', function (e) {
			if (e.target.closest('.bp-cta')) { return; }
			open(i);
		});
		p.addEventListener('focus', function () { open(i); });
		p.addEventListener('keydown', function (e) {
			if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); open(i); }
			else if (e.key === 'ArrowRight') { e.preventDefault(); (panels[i + 1] || panels[0]).focus(); }
			else if (e.key === 'ArrowLeft') { e.preventDefault(); (panels[i - 1] || panels[panels.length - 1]).focus(); }
		});
	});
})();

/* ---- Who We Are : staggered checklist reveal + badge count-up ---- */
(function () {
	'use strict';
	var list = document.getElementById('aboutChecks');
	if (!list) { return; }
	var reduce = window.matchMedia('(prefers-reduced-motion:reduce)').matches;
	var rows = [].slice.call(list.querySelectorAll('li'));
	var seen = new IntersectionObserver(function (ents) {
		ents.forEach(function (en) {
			if (!en.isIntersecting) { return; }
			rows.forEach(function (li, k) {
				setTimeout(function () { li.classList.add('in'); }, reduce ? 0 : k * 110);
			});
			seen.disconnect();
		});
	}, { threshold: 0.25 });
	seen.observe(list);

	var badge = document.querySelector('#about .about-badge .num[data-count]');
	if (badge) {
		var bseen = new IntersectionObserver(function (ents) {
			ents.forEach(function (en) {
				if (!en.isIntersecting || badge.dataset.done) { return; }
				badge.dataset.done = 1;
				var target = +badge.getAttribute('data-count');
				var unit = badge.querySelector('.unit');
				var unitHTML = unit ? unit.outerHTML : '';
				if (reduce) { badge.innerHTML = target.toLocaleString('en-US') + unitHTML; bseen.disconnect(); return; }
				var t0 = performance.now(), dur = 1500;
				(function tick(now) {
					var pr = Math.min((now - t0) / dur, 1), val = Math.floor(pr * target);
					badge.innerHTML = val.toLocaleString('en-US') + unitHTML;
					if (pr < 1) { requestAnimationFrame(tick); } else { badge.innerHTML = target.toLocaleString('en-US') + unitHTML; }
				})(t0);
				bseen.disconnect();
			});
		}, { threshold: 0.5 });
		bseen.observe(badge);
	}
})();

/* ---- Magnetic buttons (small pull toward the pointer) ---- */
(function () {
	'use strict';
	var reduce = window.matchMedia('(prefers-reduced-motion:reduce)').matches;
	var fine = window.matchMedia('(hover:hover) and (pointer:fine)').matches;
	if (reduce || !fine) { return; }
	[].slice.call(document.querySelectorAll('[data-mag]')).forEach(function (el) {
		var host = el.closest('.bp-cta') || el;
		host.addEventListener('mousemove', function (e) {
			var r = el.getBoundingClientRect();
			var x = e.clientX - (r.left + r.width / 2), y = e.clientY - (r.top + r.height / 2);
			el.style.transform = 'translate(' + (x * 0.35).toFixed(1) + 'px,' + (y * 0.35).toFixed(1) + 'px)';
		});
		host.addEventListener('mouseleave', function () { el.style.transform = ''; });
	});
})();

/* ---- Global custom cursor (fine pointer only; off for touch/reduced-motion) ---- */
(function () {
	'use strict';
	var reduce = window.matchMedia('(prefers-reduced-motion:reduce)').matches;
	var fine = window.matchMedia('(hover:hover) and (pointer:fine)').matches;
	if (reduce || !fine) { return; }
	var ring = document.createElement('div'); ring.className = 'cursor-ring';
	var dot = document.createElement('div'); dot.className = 'cursor-dot';
	document.body.appendChild(ring); document.body.appendChild(dot);
	var mx = window.innerWidth / 2, my = window.innerHeight / 2, rx = mx, ry = my, started = false;
	function onMove(e) {
		mx = e.clientX; my = e.clientY;
		dot.style.left = mx + 'px'; dot.style.top = my + 'px';
		if (!started) { started = true; document.body.classList.add('cursor-ready'); }
		var t = e.target;
		var link = t.closest('a,button,.build-panel,[data-cursor],input,select,textarea,.stage-item,.stop,.proj-card');
		var quiet = !link && !!t.closest('p,h1,h2,h3,h4,span,li,img,figure');
		ring.classList.toggle('is-link', !!link);
		ring.classList.toggle('is-quiet', quiet && !link);
	}
	window.addEventListener('mousemove', onMove);
	(function loop() {
		rx += (mx - rx) * 0.18; ry += (my - ry) * 0.18;
		ring.style.left = rx + 'px'; ring.style.top = ry + 'px';
		requestAnimationFrame(loop);
	})();
	document.addEventListener('mouseleave', function () { ring.style.opacity = 0; dot.style.opacity = 0; });
	document.addEventListener('mouseenter', function () { if (started) { ring.style.opacity = ''; dot.style.opacity = ''; } });
	window.addEventListener('touchstart', function () {
		document.body.classList.remove('cursor-ready');
		ring.remove(); dot.remove();
	}, { once: true, passive: true });
})();

/* ---- How We Work : "The Calibration Line" interactive stepper ---- */
(function () {
	'use strict';
	var section = document.getElementById('process');
	if (!section) { return; }
	var reduce = window.matchMedia('(prefers-reduced-motion:reduce)').matches;
	var stops = [].slice.call(document.querySelectorAll('#railStops .stop'));
	var items = [].slice.call(document.querySelectorAll('#stageList .stage-item'));
	var faces = [].slice.call(document.querySelectorAll('#stageFaces .stage-face'));
	var fill = document.getElementById('railFill');
	var numEl = document.getElementById('hiwStageNum');
	var nameEl = document.getElementById('hiwStageName');
	var panel = document.getElementById('stagePanel');
	var N = faces.length, cur = 0, auto = null, touched = false;
	var names = ['Design & FEA', 'Machine In-House', 'Strain Gage', 'Calibrate & Certify'];

	function setStage(i, fromUser) {
		i = (i + N) % N; cur = i;
		stops.forEach(function (s, k) {
			var on = k === i;
			s.classList.toggle('on', on);
			s.classList.toggle('done', k < i);
			s.setAttribute('aria-selected', on ? 'true' : 'false');
		});
		items.forEach(function (it, k) { it.classList.toggle('on', k === i); });
		faces.forEach(function (f, k) { f.classList.toggle('show', k === i); });
		fill.style.width = (i / (N - 1)) * 100 + '%';
		numEl.textContent = ('0' + (i + 1)).slice(-2);
		nameEl.textContent = names[i];
		if (fromUser) { stopAuto(); }
	}
	function stopAuto() { touched = true; if (auto) { clearInterval(auto); auto = null; } }

	stops.concat(items).forEach(function (el) {
		var i = +el.getAttribute('data-i');
		el.addEventListener('click', function () { setStage(i, true); });
		el.addEventListener('mouseenter', function () { if (!reduce) { setStage(i, true); } });
	});

	document.getElementById('railStops').addEventListener('keydown', function (e) {
		if (e.key === 'ArrowRight' || e.key === 'ArrowDown') { e.preventDefault(); setStage(cur + 1, true); stops[cur].focus(); }
		else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') { e.preventDefault(); setStage(cur - 1, true); stops[cur].focus(); }
		else if (e.key === 'Home') { e.preventDefault(); setStage(0, true); stops[0].focus(); }
		else if (e.key === 'End') { e.preventDefault(); setStage(N - 1, true); stops[N - 1].focus(); }
	});

	if (!reduce && window.matchMedia('(hover:hover)').matches) {
		panel.addEventListener('mousemove', function (e) {
			var r = panel.getBoundingClientRect();
			var px = (e.clientX - r.left) / r.width - 0.5;
			var py = (e.clientY - r.top) / r.height - 0.5;
			panel.style.transform = 'perspective(900px) rotateX(' + (-py * 4).toFixed(2) + 'deg) rotateY(' + (px * 5).toFixed(2) + 'deg)';
			panel.style.boxShadow = '0 30px 70px rgba(0,0,0,.5)';
		});
		panel.addEventListener('mouseleave', function () { panel.style.transform = ''; panel.style.boxShadow = ''; });
	}

	if (!reduce) {
		var seen = new IntersectionObserver(function (ents) {
			ents.forEach(function (en) {
				if (en.isIntersecting && !touched && !auto) { auto = setInterval(function () { setStage(cur + 1, false); }, 3200); }
				else if (!en.isIntersecting && auto) { clearInterval(auto); auto = null; }
			});
		}, { threshold: 0.4 });
		seen.observe(section);
	}

	setStage(0, false);
})();
