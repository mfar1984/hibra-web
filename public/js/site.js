// hibra.org: the header menu, and the traffic animation behind the Home headline.
(() => {
	const menu = document.getElementById('menu');
	const top = document.getElementById('top');
	const burger = document.getElementById('burger');
	if (!menu || !top) return;
	const narrow = () => matchMedia('(max-width: 1120px)').matches;
	const items = [...menu.querySelectorAll(':scope > div:not(.mob)')];
	items.forEach((item) => {
		const b = item.querySelector('button');
		const p = item.querySelector('.panel');
		const open = (on) => {
			items.forEach((o) => { if (o !== item && o.classList.contains('on')) { o.classList.remove('on'); o.firstElementChild.setAttribute('aria-expanded', 'false'); } });
			item.classList.toggle('on', on);
			b.setAttribute('aria-expanded', String(on));
			if (!narrow()) top.classList.toggle('open', on);
		};
		b.addEventListener('click', () => open(narrow() ? !item.classList.contains('on') : true));
		p.addEventListener('click', (e) => { if (e.target.closest('a') && !narrow()) open(false); });
		item.addEventListener('mouseenter', () => { if (!narrow()) open(true); });
		item.addEventListener('mouseleave', () => { if (!narrow()) open(false); });
	});
	burger.addEventListener('click', () => {
		const on = !top.classList.contains('open');
		top.classList.toggle('open', on);
		burger.setAttribute('aria-expanded', String(on));
		document.body.style.overflow = on ? 'hidden' : '';
	});
	addEventListener('keydown', (e) => {
		if (e.key !== 'Escape') return;
		items.forEach((o) => { o.classList.remove('on'); o.firstElementChild.setAttribute('aria-expanded', 'false'); });
		if (!narrow()) top.classList.remove('open');
	});
	const solid = () => top.classList.toggle('solid', scrollY > 40 || !document.querySelector('.hero'));
	addEventListener('scroll', solid, { passive: true });
	solid();
})();

(() => {
	const cv = document.getElementById('flow');
	if (!cv) return; // only Home has the animation
	const ctx = cv.getContext('2d');
	const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
	const P1 = new Path2D('M100 96 C90 72 66 56 66 32 C69 14 90 10 100 21 Z M109.5 102.9 C129.2 86 137 58.2 159.9 50.8 C177.9 48.1 188.2 66.8 180.8 79.7 Z M105.9 114.1 C128.1 127.6 156.9 126.5 171 145.9 C179.2 162.2 164.5 177.8 150 174.8 Z M94.1 114.1 C88.1 139.4 98.1 166.4 84 185.9 C71 198.7 51.7 189.5 50 174.8 Z M90.5 102.9 C64.6 105 41.9 122.9 19.1 115.5 C2.9 107.1 5.6 85.8 19.2 79.7 Z');
	const P2 = new Path2D('M100 96 C110 72 134 56 134 32 C131 14 110 10 100 21 Z M109.5 102.9 C135.4 105 158.1 122.9 180.9 115.5 C197.1 107.1 194.4 85.8 180.8 79.7 Z M105.9 114.1 C111.9 139.4 101.9 166.4 116 185.9 C129 198.7 148.3 189.5 150 174.8 Z M94.1 114.1 C71.9 127.6 43.1 126.5 29 145.9 C20.8 162.2 35.5 177.8 50 174.8 Z M90.5 102.9 C70.8 86 63 58.2 40.1 50.8 C22.1 48.1 11.8 66.8 19.2 79.7 Z');
	let W, H, fx, fy, fs, dpr, lanes;
	const dots = [], rings = [];
	let pulse = 0, t0 = performance.now(), spin = 0;

	function size() {
		dpr = Math.min(devicePixelRatio || 1, 2);
		W = cv.clientWidth; H = cv.clientHeight;
		cv.width = W * dpr; cv.height = H * dpr;
		ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
		const narrow = W < 860;
		fs = narrow ? Math.min(W * 0.55, 240) : Math.min(H * 0.62, 400);
		fx = narrow ? W * 0.64 : W * 0.72;
		fy = narrow ? H - fs * 0.62 : H * 0.52;
		lanes = Array.from({ length: narrow ? 9 : 15 }, (_, i) => (i + 0.5) / (narrow ? 9 : 15));
	}
	function spawn() {
		const bad = Math.random() < 0.22;
		const lane = lanes[(Math.random() * lanes.length) | 0];
		dots.push({ x: -10, y0: lane * H, y: lane * H, bad, v: 1.4 + Math.random() * 1.6, r: bad ? 2.6 : 2, passed: false, a: 1 });
	}
	function draw(now) {
		const dt = Math.min((now - t0) / 16.7, 3); t0 = now;
		ctx.clearRect(0, 0, W, H);
		// lines of the network beyond the firewall
		ctx.strokeStyle = 'rgba(141,180,255,0.07)';
		ctx.lineWidth = 1;
		for (const l of lanes) { ctx.beginPath(); ctx.moveTo(0, l * H); ctx.lineTo(W, l * H); ctx.stroke(); }
		if (!still && Math.random() < 0.55 * dt) spawn();
		const gate = fs * 0.18;
		for (let i = dots.length - 1; i >= 0; i--) {
			const d = dots[i];
			d.x += d.v * dt * 2.2;
			// all traffic is drawn to the flower's centre as it nears it
			const dx = fx - d.x;
			if (!d.passed) {
				const pull = Math.max(0, 1 - Math.abs(dx) / (W * 0.45));
				d.y += (fy - d.y) * 0.05 * pull * pull * dt;
			} else {
				d.y += (d.y0 - d.y) * 0.03 * dt;
			}
			if (!d.passed && Math.abs(dx) < gate) {
				if (d.bad) {
					rings.push({ x: d.x, y: d.y, r: 2, a: 0.9 });
					pulse = 1;
					dots.splice(i, 1);
					continue;
				}
				d.passed = true;
			}
			if (d.x > W + 20) { dots.splice(i, 1); continue; }
			ctx.beginPath();
			ctx.fillStyle = d.bad ? '#ff6b6b' : '#8db4ff';
			ctx.shadowColor = ctx.fillStyle; ctx.shadowBlur = 8;
			ctx.arc(d.x, d.y, d.r, 0, Math.PI * 2);
			ctx.fill();
		}
		ctx.shadowBlur = 0;
		for (let i = rings.length - 1; i >= 0; i--) {
			const r = rings[i];
			r.r += 1.6 * dt; r.a -= 0.03 * dt;
			if (r.a <= 0) { rings.splice(i, 1); continue; }
			ctx.beginPath(); ctx.strokeStyle = `rgba(255,107,107,${r.a})`; ctx.lineWidth = 1.5;
			ctx.arc(r.x, r.y, r.r, 0, Math.PI * 2); ctx.stroke();
		}
		// the flower: a glow when it stops something, and a slow turn
		pulse = Math.max(0, pulse - 0.025 * dt);
		spin += still ? 0 : 0.0012 * dt;
		const g = ctx.createRadialGradient(fx, fy, 0, fx, fy, fs * 0.75);
		g.addColorStop(0, `rgba(36,104,242,${0.28 + pulse * 0.25})`); g.addColorStop(1, 'rgba(36,104,242,0)');
		ctx.fillStyle = g; ctx.beginPath(); ctx.arc(fx, fy, fs * 0.75, 0, Math.PI * 2); ctx.fill();
		const k = fs / 190;
		ctx.save();
		ctx.translate(fx, fy); ctx.rotate(spin); ctx.scale(k * (1 + pulse * 0.03), k * (1 + pulse * 0.03)); ctx.translate(-100, -104);
		ctx.fillStyle = '#2468f2'; ctx.fill(P1);
		ctx.fillStyle = '#8db4ff'; ctx.fill(P2);
		ctx.restore();
		if (!still) requestAnimationFrame(draw);
	}
	size();
	addEventListener('resize', size);
	if (still) { for (let i = 0; i < 40; i++) { spawn(); dots[i].x = Math.random() * W; } }
	requestAnimationFrame(draw);
})();

// Home: sections that come in once, a console that keeps working, a packet on the path,
// and a terminal that types. All of it stays still for people who ask for less motion.
(() => {
	const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
	const seen = new IntersectionObserver((es) => es.forEach((e) => {
		if (!e.isIntersecting) return;
		e.target.classList.add('in');
		seen.unobserve(e.target);
		e.target.dispatchEvent(new Event('shown'));
	}), { threshold: 0.18 });
	document.querySelectorAll('.rv').forEach((el, i) => { el.style.transitionDelay = `${(i % 2) * 120}ms`; seen.observe(el); });

	// the console: new events arrive at the top, the oldest leaves
	const feed = document.getElementById('feed');
	const count = document.getElementById('blocked');
	const events = [
		['r', 'Blocked', 'Port scan from outside', 'from 45.x.x.x'],
		['b', 'Allowed', 'Microsoft 365', 'laptop-hr'],
		['r', 'Blocked', 'Phishing site', 'phone-reception'],
		['b', 'Allowed', 'Software update', 'server-01'],
		['r', 'Blocked', 'Too many sign-in attempts', 'from 103.x.x.x'],
		['r', 'Blocked', 'Gambling category', 'guest Wi-Fi'],
		['b', 'Allowed', 'Zoom meeting', 'meeting-room'],
		['r', 'Blocked', 'File type .exe in download', 'laptop-sales'],
		['r', 'Blocked', 'Known command server', 'camera-lobby'],
	];
	let n = 0, total = 1206;
	if (feed && !still) setInterval(() => {
		if (document.hidden) return;
		const [c, act, what, who] = events[n++ % events.length];
		const row = document.createElement('div');
		row.className = 'new' + (c === 'r' ? ' blk' : '');
		row.innerHTML = `<span class="dot ${c}"></span>${act}<em>${what}</em><small>${who}</small>`;
		feed.prepend(row);
		if (feed.children.length > 5) feed.lastElementChild.remove();
		if (c === 'r' && count) {
			total += 1;
			count.textContent = total.toLocaleString('en');
			count.classList.add('bump');
			setTimeout(() => count.classList.remove('bump'), 500);
		}
	}, 2200);

	// the path: a packet runs the five steps; every third one is stopped at the end
	const path = document.getElementById('path');
	if (path && !still) {
		const pkt = path.querySelector('.pkt');
		const steps = [...path.querySelectorAll('li')];
		let run = 0;
		const go = () => {
			if (document.hidden || matchMedia('(max-width: 1100px)').matches) return setTimeout(go, 1500);
			const bad = run++ % 3 === 2;
			pkt.classList.toggle('bad', bad);
			const w = path.clientWidth;
			const t0 = performance.now(), dur = 3600;
			steps.forEach((s) => s.classList.remove('lit'));
			const tick = (t) => {
				const k = Math.min(1, (t - t0) / dur);
				const x = k * (steps[steps.length - 1].offsetLeft + 14);
				pkt.style.opacity = k < 0.97 ? 1 : 0;
				pkt.style.transform = `translateX(${x}px)`;
				steps.forEach((s) => { if (x >= s.offsetLeft + 4) s.classList.add('lit'); });
				if (k < 1) requestAnimationFrame(tick); else setTimeout(go, 900);
			};
			requestAnimationFrame(tick);
		};
		path.closest('.sec').querySelector('.rv')?.addEventListener('shown', () => setTimeout(go, 300), { once: true });
	}

	// the terminal: tabs, and the chosen one types itself out
	const tabs = document.querySelectorAll('.tabs [data-tab]');
	const panes = document.querySelectorAll('.term [data-pane]');
	const html = new Map([...panes].map((p) => [p, p.innerHTML]));
	let typing = 0;
	const type = (pane) => {
		const id = ++typing;
		const full = html.get(pane);
		if (still) { pane.innerHTML = full; return; }
		// type the text, but put tags in whole so the colours hold
		const parts = full.split(/(<[^>]+>)/);
		let out = '', pi = 0, ci = 0;
		const step = () => {
			if (id !== typing) return;
			let budget = 3;
			while (budget > 0 && pi < parts.length) {
				const part = parts[pi];
				if (part.startsWith('<')) { out += part; pi++; continue; }
				if (ci < part.length) { out += part[ci++]; budget--; } else { pi++; ci = 0; }
			}
			pane.innerHTML = out + (pi < parts.length ? '<span class="cur"></span>' : '<span class="cur"></span>');
			if (pi < parts.length) setTimeout(step, 16);
		};
		step();
	};
	tabs.forEach((t) => t.addEventListener('click', () => {
		tabs.forEach((o) => o.setAttribute('aria-selected', String(o === t)));
		panes.forEach((p) => { p.hidden = p.dataset.pane !== t.dataset.tab; if (!p.hidden) type(p); });
	}));
	const term = document.querySelector('.term');
	if (term) {
		if (!still) panes.forEach((p) => { if (!p.hidden) p.innerHTML = ''; });
		term.addEventListener('shown', () => panes.forEach((p) => { if (!p.hidden) type(p); }), { once: true });
	}
})();


// Partner Application: show the chosen logo, and say at once when it is not a PNG of 2 MB or less.
document.querySelectorAll('.logo-pick').forEach((box) => {
	const input = box.querySelector('input[type=file]'), img = box.querySelector('.logo-prev img'), name = box.querySelector('.logo-txt b');
	input.addEventListener('change', () => {
		const f = input.files[0];
		let msg = '';
		if (f && f.type !== 'image/png') msg = 'The logo must be a PNG file.';
		else if (f && f.size > 2 * 1024 * 1024) msg = 'The logo must be 2 MB or smaller.';
		box.querySelector('.err.live')?.remove();
		box.classList.toggle('has-err', !!msg);
		if (msg) { input.value = ''; img.hidden = true; name.textContent = 'Choose a PNG file'; box.insertAdjacentHTML('beforeend', `<p class="err live">${msg}</p>`); return; }
		if (f) { img.src = URL.createObjectURL(f); img.hidden = false; name.textContent = f.name; }
	});
});
