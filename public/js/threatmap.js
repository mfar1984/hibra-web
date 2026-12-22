// Threat Map: lines travel from each country that attacks came from to the HibraOS mark,
// where they stop. The mark stands for all firewalls and is no place on the map. The map file is the one the Partner Locator draws with.
(() => {
	const box = document.getElementById('threat-map'), dataEl = document.getElementById('threat-map-data');
	if (!box || !dataEl) return;
	const list = JSON.parse(dataEl.textContent || '[]');
	const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
	const X = (l) => (l + 180) / 360 * 1000, Y = (l) => (84 - l) / 142 * 395;
	// Where a line starts, for countries whose outline's middle is far from where people live.
	const AT = { US: [-98, 39], RU: [60, 58], FR: [2.5, 46.5], CA: [-105, 57], NL: [5.3, 52.2], ID: [113, -2], SG: [103.8, 1.3], NO: [9, 61], HK: [114.1, 22.3], NZ: [173, -41], CL: [-71, -33] };
	const esc = (s) => String(s).replace(/[&<>"]/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;' }[c]));
	fetch('/maps/world.json').then((r) => r.json()).then((W) => {
		const at = {}, label = {};
		let d = '';
		for (const c of Object.values(W.countries)) {
			label[c.code] = c.label;
			if (c.code === 'AQ' || !c.box || !c.rings) continue;
			at[c.code] = [X((c.box[0] + c.box[2]) / 2), Y((c.box[1] + c.box[3]) / 2)];
			for (const r of c.rings) {
				let x = 0, y = 0;
				for (let i = 0; i < r.length; i += 2) { x += r[i]; y += r[i + 1]; d += (i ? 'L' : 'M') + X(x * W.step).toFixed(1) + ' ' + Y(y * W.step).toFixed(1); }
				d += 'Z';
			}
		}
		for (const [c, p] of Object.entries(AT)) at[c] = [X(p[0]), Y(p[1])];
		const from = list.filter((c) => at[c.c] && c.n > 0), max = Math.max(1, ...from.map((c) => c.n));
		const T = [500, 450];
		let s = `<svg viewBox="0 0 1000 494"><path class="tm-land" d="${d}"/>`;
		from.forEach((c, i) => {
			const [x, y] = at[c.c], p = `M${x.toFixed(1)} ${y.toFixed(1)} Q${((x + T[0]) / 2).toFixed(1)} ${(Math.min(y, T[1]) - 90 - Math.abs(x - T[0]) * 0.12).toFixed(1)} ${T[0]} ${T[1]}`;
			s += `<path class="tm-arc" d="${p}"/>`;
			if (!still) s += `<circle r="${(1.6 + 2.4 * Math.sqrt(c.n / max)).toFixed(1)}" class="tm-dot"><animateMotion dur="${2.2 + (i % 5) * 0.5}s" begin="${(i * 0.31).toFixed(2)}s" repeatCount="indefinite" path="${p}"/></circle>`;
			s += `<circle cx="${x.toFixed(1)}" cy="${y.toFixed(1)}" r="2.5" class="tm-dot"><title>${esc(label[c.c] || c.c)}: ${c.n.toLocaleString('en')}</title></circle>`;
		});
		// The mark is not a place: where the firewalls are is never shown. It sits under the map, past a line.
		s += `<line x1="60" y1="412" x2="940" y2="412" class="tm-edge"/><circle cx="500" cy="450" r="15" class="tm-mark"/><circle cx="500" cy="450" r="15" class="tm-ring"/><text x="500" y="486" text-anchor="middle" class="tm-text">Stopped here by HibraOS firewalls, wherever they are</text></svg>`;
		box.innerHTML = s;
	}).catch(() => { box.hidden = true; });
})();
