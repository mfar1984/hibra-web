// Threat Map: lines travel from each country that attacks came from to the countries where
// HibraOS firewalls stopped them. Of a firewall only its country is known here. The map file
// is the one the Partner Locator draws with.
(() => {
	const box = document.getElementById('threat-map'), dataEl = document.getElementById('threat-map-data');
	if (!box || !dataEl) return;
	const list = JSON.parse(dataEl.textContent || '[]');
	const still = matchMedia('(prefers-reduced-motion: reduce)').matches;
	const X = (l) => (l + 180) / 360 * 1000, Y = (l) => (84 - l) / 142 * 395;
	// Where a line starts or ends, for countries whose outline's middle is far from where people live.
	const AT = { US: [-98, 39], RU: [60, 58], FR: [2.5, 46.5], CA: [-105, 57], NL: [5.3, 52.2], ID: [113, -2], SG: [103.8, 1.3], NO: [9, 61], HK: [114.1, 22.3], NZ: [173, -41], CL: [-71, -33], MY: [102, 4] };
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
		const flows = list.filter((f) => at[f.f] && f.n > 0), max = Math.max(1, ...flows.map((f) => f.n));
		// A report whose firewall's country is not known ends at one mark under the map, which is no place.
		const MARK = [500, 450], loose = flows.some((f) => !at[f.t]);
		const n = (v) => v.toFixed(1);
		let s = `<svg viewBox="0 0 1000 ${loose ? 494 : 400}"><path class="tm-land" d="${d}"/>`, ends = {}, starts = {};
		flows.forEach((f, i) => {
			const [x, y] = at[f.f], [tx, ty] = at[f.t] || MARK;
			starts[f.f] = (starts[f.f] || 0) + f.n;
			if (at[f.t]) ends[f.t] = (ends[f.t] || 0) + f.n;
			if (f.f === f.t) return;
			const far = Math.hypot(tx - x, ty - y), p = `M${n(x)} ${n(y)} Q${n((x + tx) / 2)} ${n(Math.min(y, ty) - 24 - far * 0.2)} ${n(tx)} ${n(ty)}`;
			s += `<path class="tm-arc" d="${p}"/>`;
			if (!still) s += `<circle r="${n(1.6 + 2.4 * Math.sqrt(f.n / max))}" class="tm-dot"><animateMotion dur="${2.2 + (i % 5) * 0.5}s" begin="${n(i * 0.31)}s" repeatCount="indefinite" path="${p}"/></circle>`;
		});
		for (const [c, v] of Object.entries(starts)) s += `<circle cx="${n(at[c][0])}" cy="${n(at[c][1])}" r="2.5" class="tm-dot"><title>From ${esc(label[c] || c)}: ${v.toLocaleString('en')}</title></circle>`;
		Object.entries(ends).forEach(([c, v], i) => {
			const [x, y] = at[c];
			s += `<circle cx="${n(x)}" cy="${n(y)}" r="6" class="tm-ring" style="animation-delay:${n(i * 0.4)}s"/><circle cx="${n(x)}" cy="${n(y)}" r="6" class="tm-mark"><title>Stopped in ${esc(label[c] || c)}: ${v.toLocaleString('en')}</title></circle>`;
		});
		if (loose) s += `<line x1="60" y1="412" x2="940" y2="412" class="tm-edge"/><circle cx="500" cy="450" r="15" class="tm-mark"/><circle cx="500" cy="450" r="15" class="tm-ring"/><text x="500" y="486" text-anchor="middle" class="tm-text">Stopped by HibraOS firewalls whose country is not known</text>`;
		box.innerHTML = s + '</svg><p class="tm-key"><i class="tm-k1"></i>Where an attack came from<i class="tm-k2"></i>A country where HibraOS firewalls stopped it</p>';
	}).catch(() => { box.hidden = true; });
})();
