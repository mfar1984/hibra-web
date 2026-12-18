// Partner Locator: the map above the partners, and the filters that change both at once.
// The page works without this file as a plain form; this draws the maps (public/maps,
// built by tools/build-maps.py) and filters without reloading.
(() => {
	const box = document.getElementById('locator'), dataEl = document.getElementById('locator-data');
	if (!box || !dataEl) return;
	const D = JSON.parse(dataEl.textContent);
	const form = box.querySelector('form'), mapEl = box.querySelector('[data-map]');
	const $ = (s) => box.querySelector(s), $$ = (s) => [...box.querySelectorAll(s)];
	const cards = new Map($$('.pl-card').map((c) => [+c.dataset.i, c]));
	const S = { region: D.region, country: D.country, area: D.state, visitor: D.visitor };
	let W = null;                 // the world map, once loaded
	const STATES = {};            // country code -> {state: rings}
	const FRAME = 540;

	// ---- Map data ----
	const unpack = (rings, step) => rings.map((r) => { const o = new Array(r.length); let x = 0, y = 0;
		for (let i = 0; i < r.length; i += 2) { x += r[i]; y += r[i + 1]; o[i] = +(x * step).toFixed(3); o[i + 1] = +(y * step).toFixed(3); } return o; });
	const country = (c) => W?.countries[c];
	const label = (c) => country(c)?.label || c;
	const regionOf = (c) => country(c)?.region || '';
	const norm = (s) => (s || '').toLowerCase().replace(/^(w\.?p\.?|wilayah persekutuan)\s*/, '').replace(/[^a-z]/g, '');
	const ALIAS = { penang: 'pulaupinang', malacca: 'melaka', kualalumpur: 'kualalumpur' };
	function stateKey(code, name) {
		const st = STATES[code]; if (!st || !name) return null;
		const n = ALIAS[norm(name)] || norm(name);
		return Object.keys(st).find((k) => norm(k) === n || norm(k).includes(n) || n.includes(norm(k))) || null;
	}

	// ---- Who is shown ----
	const ticked = (f) => $$(`input[data-f=${f}]:checked`).map((i) => i.value);
	const allTypes = () => $$('input[data-f=type]').length;
	function shown() {
		const types = ticked('type'), levels = ticked('level');
		return D.partners.filter((p) => levels.includes(p.level) && (types.length === allTypes() || p.activities.some((a) => types.includes(a))));
	}
	const areaOf = (p) => p.state || p.city || '';
	const sameArea = (p) => !S.area || [p.state, p.city].some((v) => (v || '').toLowerCase() === S.area.toLowerCase());
	const inView = (list) => list.filter((p) => (!S.region || regionOf(p.country) === S.region) && (!S.country || p.country === S.country) && (!S.country || sameArea(p)));

	// ---- Projection ----
	function bounds(rings) {
		let a = 180, b = 90, c = -180, d = -90;
		for (const r of rings) for (let i = 0; i < r.length; i += 2) { a = Math.min(a, r[i]); c = Math.max(c, r[i]); b = Math.min(b, r[i + 1]); d = Math.max(d, r[i + 1]); }
		return [a, b, c, d];
	}
	function projector([x0, y0, x1, y1], width, height) {
		const cos = Math.cos(((y0 + y1) / 2) * Math.PI / 180);
		if (height) {
			const want = width / height, have = ((x1 - x0) * cos) / (y1 - y0);
			if (have < want) { const g = ((y1 - y0) * want / cos - (x1 - x0)) / 2; x0 -= g; x1 += g; }
			else { const g = ((x1 - x0) * cos / want - (y1 - y0)) / 2; y0 -= g; y1 += g; }
		}
		const k = width / ((x1 - x0) * cos);
		return { w: width, h: Math.round((y1 - y0) * k), at: (lon, lat) => [+((lon - x0) * cos * k).toFixed(1), +((y1 - lat) * k).toFixed(1)] };
	}
	const frameFor = ([x0, y0, x1, y1]) => Math.max(440, Math.min(520, Math.round(1000 * (y1 - y0) / ((x1 - x0) * Math.cos(((y0 + y1) / 2) * Math.PI / 180)))));
	const path = (rings, pr) => rings.map((r) => { let d = ''; for (let i = 0; i < r.length; i += 2) { const [x, y] = pr.at(r[i], r[i + 1]); d += (i ? 'L' : 'M') + x + ' ' + y; } return d + 'Z'; }).join('');
	const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);
	const shade = (n) => 'n' + Math.min(n, 3);

	// Where a partner's pin goes: its own spot, else the middle of its state, else of its country.
	function spot(p) {
		if (p.lat != null && p.lon != null) return [p.lon, p.lat];
		const c = country(p.country); if (!c) return null;
		const k = stateKey(c.code, p.state);
		if (k) { const [a, b, x, y] = bounds([STATES[c.code][k].reduce((m, r) => r.length > m.length ? r : m)]); return [(a + x) / 2, (b + y) / 2]; }
		return [(c.box[0] + c.box[2]) / 2, (c.box[1] + c.box[3]) / 2];
	}

	// A region's map closes in on its countries with partners; with none it shows the region.
	const REGIONBOX = { 'North America': [-140, 22, -55, 62], 'Latin America': [-112, -55, -35, 30], 'Europe': [-11, 35, 32, 66], 'Middle East': [26, 13, 72, 41], 'Africa': [-18, -35, 52, 37], 'Asia Pacific': [68, -45, 178, 46] };
	function focusBox(region, list) {
		const have = [...new Set(list.filter((p) => regionOf(p.country) === region).map((p) => p.country))].filter(country);
		if (!have.length) return REGIONBOX[region];
		let [a, b, c, d] = have.reduce((m, k) => { const x = country(k).box; return [Math.min(m[0], x[0]), Math.min(m[1], x[1]), Math.max(m[2], x[2]), Math.max(m[3], x[3])]; }, [180, 90, -180, -90]);
		const grow = (lo, hi, min) => { const m = (lo + hi) / 2, h = Math.max((hi - lo) * 1.3, min) / 2; return [m - h, m + h]; };
		[a, c] = grow(a, c, 40); [b, d] = grow(b, d, 26);
		return [a, Math.max(b, -60), c, Math.min(d, 80)];
	}

	function pins(list, pr, clickable) {
		const towns = {};
		for (const p of list) { const at = spot(p); if (!at) continue; const t = p.city || p.state || label(p.country); (towns[t] ??= { at, n: 0, area: areaOf(p) }).n++; }
		return Object.entries(towns).map(([town, { at, n, area }]) => { const [x, y] = pr.at(...at);
			return `<g class="pin ${S.area && S.area.toLowerCase() === area.toLowerCase() ? 'on' : ''}" ${clickable && area ? `data-area="${esc(area)}" tabindex="0" role="button"` : ''} transform="translate(${x} ${y})"><title>${esc(town)}: ${n} ${n === 1 ? 'partner' : 'partners'}</title><circle r="${n > 1 ? 11 : 9}"/><text>${n}</text></g>`; }).join('');
	}

	function drawMap(list) {
		const key = (k, on) => { const el = $(`[data-key-${k}]`); if (el) el.hidden = !on; };
		if (!S.country) {
			const b = S.region ? focusBox(S.region, list) : [-170, -56, 190, 80];
			const pr = projector(b, 1000, S.region ? frameFor(b) : FRAME);
			const n = {}; for (const p of list) n[p.country] = (n[p.country] || 0) + 1;
			const land = `<path class="plain" d="${path(W.land, pr)}"/>`;
			const shapes = Object.entries(W.countries).filter(([, c]) => c.rings).map(([name, c]) => {
				const cnt = n[name] || 0, out = S.region && c.region !== S.region;
				return `<path d="${path(c.rings, pr)}" class="${shade(cnt)} ${name === S.visitor ? 'here' : ''} ${out ? 'out' : ''}" data-country="${esc(name)}"><title>${esc(c.label)}${cnt ? `: ${cnt} ${cnt === 1 ? 'partner' : 'partners'}` : ''}</title></path>`; }).join('');
			mapEl.innerHTML = `<svg viewBox="0 0 ${pr.w} ${pr.h}" role="img" aria-label="${esc(S.region || 'World')} map of partners">${land}${shapes}</svg>`;
			key('here', !!S.visitor); key('pin', false); $('[data-credit-osm]').hidden = true;
			return;
		}
		const c = country(S.country);
		const st = STATES[c.code];
		const inC = list.filter((p) => p.country === S.country);
		const pr = projector((() => {
			let bb = c.box.slice();
			if (bb[2] - bb[0] < 3) { const m = (bb[0] + bb[2]) / 2; bb = [m - 1.5, bb[1], m + 1.5, bb[3]]; }
			if (bb[3] - bb[1] < 2) { const m = (bb[1] + bb[3]) / 2; bb = [bb[0], m - 1, bb[2], m + 1]; }
			const px = (bb[2] - bb[0]) * .06, py = (bb[3] - bb[1]) * .08;
			return [bb[0] - px, bb[1] - py, bb[2] + px, bb[3] + py];
		})(), 1000, FRAME);
		const bg = `<path class="bg" d="${path(W.land, pr)}"/>` + Object.entries(W.countries).filter(([n, x]) => x.rings && n !== S.country).map(([, x]) => `<path class="bg" d="${path(x.rings, pr)}"/>`).join('');
		let body;
		if (st) {
			const n = {}; for (const p of inC) { const k = stateKey(c.code, p.state); if (k) n[k] = (n[k] || 0) + 1; }
			body = Object.entries(st).map(([a, r]) => `<path d="${path(r, pr)}" class="land ${shade(n[a] || 0)} ${S.area && norm(S.area) === norm(a) ? 'sel' : ''}" ${n[a] ? `data-area="${esc(a)}" tabindex="0" role="button"` : ''}><title>${esc(a)}${n[a] ? `: ${n[a]} ${n[a] === 1 ? 'partner' : 'partners'}` : ''}</title></path>`).join('') + pins(inC, pr, false);
		} else {
			body = (c.rings ? `<path class="land own" d="${path(c.rings, pr)}"><title>${esc(c.label)}</title></path>` : '') + pins(inC, pr, true)
				+ [...new Map(inC.map((p) => [p.city || p.state, p])).values()].map((p) => { const at = spot(p); if (!at || !(p.city || p.state)) return ''; const [x, y] = pr.at(...at); return `<text class="lbl" x="${x + 14}" y="${y + 4}">${esc(p.city || p.state)}</text>`; }).join('');
		}
		mapEl.innerHTML = `<svg viewBox="0 0 ${pr.w} ${pr.h}" role="img" aria-label="Map of ${esc(c.label)}">${bg}${body}</svg>`;
		key('here', false); key('pin', inC.length > 0); $('[data-credit-osm]').hidden = !st;
	}

	// ---- The page around the map ----
	function countryOptions() {
		const sel = $('select[data-f=country]'), n = {};
		for (const p of D.partners) n[p.country] = (n[p.country] || 0) + 1;
		const list = Object.entries(W.countries).filter(([, c]) => !S.region || c.region === S.region).sort((a, b) => a[1].label.localeCompare(b[1].label));
		sel.innerHTML = `<option value="">${S.region ? 'All countries in ' + esc(S.region) : 'All countries'}</option>`
			+ list.map(([name, c]) => `<option value="${esc(name)}" ${name === S.country ? 'selected' : ''}>${esc(c.label)}${n[name] ? ` (${n[name]})` : ''}</option>`).join('');
		$('select[data-f=region]').value = S.region;
	}

	function render(changedRegion) {
		const list = shown(), view = inView(list);
		if (changedRegion) countryOptions(); else $('select[data-f=country]').value = S.country;
		const where = S.country ? (S.area ? S.area + ', ' : '') + label(S.country) : (S.region || 'the world');
		const nc = new Set(view.map((p) => p.country)).size, cnt = view.length, word = (k) => k === 1 ? 'partner' : 'partners';
		$('[data-where]').textContent = where;
		$('[data-summary]').textContent = !cnt ? 'No partner here yet' : S.country ? `${cnt} ${word(cnt)} in ${where}` : `${cnt} ${word(cnt)} in ${nc} ${nc === 1 ? 'country' : 'countries'}${S.region ? ' in ' + S.region : ''}`;
		const ids = new Set(view.map((p) => p.i));
		cards.forEach((el, i) => { el.hidden = !ids.has(i); });
		const head = $('[data-list-head]'); head.hidden = !cnt; head.textContent = `${cnt === 1 ? 'One partner' : cnt + ' partners'}, highest level first`;
		$('[data-none]').hidden = cnt > 0; $('[data-none-where]').textContent = where;
		$('[data-here]').hidden = !(S.visitor && S.visitor === S.country);
		const area = $('[data-area]'); area.hidden = !S.area;
		if (S.area) { $('[data-area-name]').textContent = S.area; $('[data-area-country]').textContent = label(S.country); }
		$$('input[data-f=state]').forEach((i) => i.remove());
		drawMap(list);
		const q = new URLSearchParams();
		q.set('region', S.region);
		if (S.country) q.set('country', S.country);
		if (S.area) q.set('state', S.area);
		const t = ticked('type'), l = ticked('level');
		if (t.length !== allTypes()) (t.length ? t : ['']).forEach((v) => q.append('type[]', v));
		if (l.length !== $$('input[data-f=level]').length) (l.length ? l : ['']).forEach((v) => q.append('level[]', v));
		history.replaceState(null, '', location.pathname + '?' + q.toString());
	}

	async function go(changes, changedRegion) {
		Object.assign(S, changes);
		const c = S.country && country(S.country);
		if (c && W.states[c.code] && !STATES[c.code]) {
			try {
				const r = await fetch(`${D.maps}/states/${c.code}.json?v=${D.version}`);
				const j = await r.json(); STATES[c.code] = Object.fromEntries(Object.entries(j.states).map(([k, v]) => [k, unpack(v, j.step)]));
			} catch { /* the country outline and pins still show */ }
		}
		render(changedRegion);
	}

	// ---- Events ----
	form.addEventListener('submit', (e) => e.preventDefault());
	$('select[data-f=region]').addEventListener('change', (e) => go({ region: e.target.value, country: '', area: '' }, true));
	$('select[data-f=country]').addEventListener('change', (e) => { const c = e.target.value; go(c ? { country: c, region: regionOf(c), area: '' } : { country: '', area: '' }, !!c && regionOf(c) !== S.region); });
	$$('input[data-f=type], input[data-f=level]').forEach((i) => i.addEventListener('change', () => render(false)));
	$('[data-clear-area]').addEventListener('click', (e) => { e.preventDefault(); go({ area: '' }); });
	const pick = (t) => {
		const c = t.closest('[data-country]'), a = t.closest('[data-area]');
		if (a) go({ area: S.area && S.area.toLowerCase() === a.dataset.area.toLowerCase() ? '' : a.dataset.area });
		else if (c) go({ country: c.dataset.country, region: regionOf(c.dataset.country), area: '' }, regionOf(c.dataset.country) !== S.region);
	};
	mapEl.addEventListener('click', (e) => pick(e.target));
	mapEl.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); pick(e.target); } });

	// ---- The band: partners around the world, linked to the visitor's country ----
	function band() {
		const el = document.querySelector('.pl-bandmap'); if (!el) return;
		const pr = projector([-170, -56, 190, 80], 1000);
		const land = Object.values(W.countries).filter((c) => c.rings).map((c) => path(c.rings, pr)).join('') + path(W.land, pr);
		const towns = [...new Map(D.partners.map((p) => [`${p.country}|${p.city || p.state}`, p])).values()].map((p) => ({ p, at: spot(p) })).filter((t) => t.at);
		const home = S.visitor && country(S.visitor) ? spot({ country: S.visitor }) : null;
		const [hx, hy] = home ? pr.at(...home) : [0, 0];
		const arcs = home ? towns.filter((t) => t.p.country !== S.visitor).map((t) => { const [x, y] = pr.at(...t.at); return `<path class="arc" d="M${x} ${y} Q${(x + hx) / 2} ${Math.min(y, hy) - Math.abs(x - hx) * .25} ${hx} ${hy}"/>`; }).join('') : '';
		const dots = towns.map((t, i) => { const [x, y] = pr.at(...t.at); return `<circle class="ring" style="--i:${i % 12}" cx="${x}" cy="${y}" r="3.5"/><circle class="dot" cx="${x}" cy="${y}" r="2.6"/>`; }).join('');
		el.innerHTML = `<svg viewBox="0 0 ${pr.w} ${pr.h}" preserveAspectRatio="xMaxYMid slice"><path class="w" d="${land}"/>${arcs}${dots}${home ? `<circle class="home" cx="${hx}" cy="${hy}" r="4"/>` : ''}</svg>`;
	}

	fetch(`${D.maps}/world.json?v=${D.version}`).then((r) => r.json()).then(async (j) => {
		for (const c of Object.values(j.countries)) if (c.rings) c.rings = unpack(c.rings, j.step);
		j.land = unpack(j.land, j.step);
		W = j;
		if (S.visitor && !country(S.visitor)) S.visitor = null;
		box.classList.add('js');
		await go({}, true);
		band();
	}).catch(() => { mapEl.innerHTML = '<p class="pl-mapwait">The map cannot be shown just now. The partners are listed below.</p>'; });
})();
