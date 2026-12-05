/* Galactic Buzz site script (v2). Vanilla JS, no libraries.
   Every block checks that its element exists, so one file serves every page.
   Content is fully visible without this file; it only adds behaviour. */
(function () {
	'use strict';
	const $ = (s, r = document) => r.querySelector(s);
	const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
	const ico = (id, size = 16, cls = '') => `<svg width="${size}" height="${size}"${cls ? ` class="${cls}"` : ''} aria-hidden="true" focusable="false"><use href="#i-${id}"/></svg>`;
	const reduce = matchMedia('(prefers-reduced-motion: reduce)').matches;
	const fine = matchMedia('(hover: hover) and (pointer: fine)').matches;
	const cfg = window.GB || {};
	const esc = s => String(s).replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
	const inView = (el, cb, opts) => {
		if (!('IntersectionObserver' in window)) { cb(true); return; }
		new IntersectionObserver(es => es.forEach(e => cb(e.isIntersecting)), opts || { threshold: 0.15 }).observe(el);
	};

	/* ---------- Toast (§4.16) ---------- */
	let toastTimer;
	function toast(msg) {
		const t = $('#toast');
		if (!t) return;
		$('.toast__t', t).textContent = msg;
		t.classList.add('is-on');
		clearTimeout(toastTimer);
		toastTimer = setTimeout(() => t.classList.remove('is-on'), 3500);
	}

	/* ---------- Nav: scroll state and mobile menu (§4.1) ---------- */
	const nav = $('#siteNav');
	if (nav) {
		const onScroll = () => nav.classList.toggle('is-scrolled', scrollY > 24);
		addEventListener('scroll', onScroll, { passive: true });
		onScroll();
	}
	const menuBtn = $('#menuBtn'), mnav = $('#mnav');
	if (menuBtn && mnav) {
		const focusables = () => [menuBtn].concat($$('a[href], button', mnav));
		const close = (restore) => {
			if (mnav.hidden) return;
			mnav.classList.remove('is-open');
			menuBtn.setAttribute('aria-expanded', 'false');
			menuBtn.setAttribute('aria-label', 'Open menu');
			document.body.classList.remove('no-scroll');
			setTimeout(() => { if (menuBtn.getAttribute('aria-expanded') === 'false') mnav.hidden = true; }, reduce ? 0 : 240);
			if (restore) menuBtn.focus();
		};
		const open = () => {
			mnav.hidden = false;
			void mnav.offsetWidth;
			mnav.classList.add('is-open');
			menuBtn.setAttribute('aria-expanded', 'true');
			menuBtn.setAttribute('aria-label', 'Close menu');
			document.body.classList.add('no-scroll');
			const first = $('a', mnav);
			if (first) first.focus();
		};
		menuBtn.addEventListener('click', () => (menuBtn.getAttribute('aria-expanded') === 'true' ? close(true) : open()));
		mnav.addEventListener('click', e => { if (e.target.closest('a')) close(false); });
		document.addEventListener('click', e => { if (!mnav.hidden && !nav.contains(e.target)) close(false); });
		document.addEventListener('keydown', e => {
			if (mnav.hidden) return;
			if (e.key === 'Escape') { e.preventDefault(); close(true); return; }
			if (e.key === 'Tab') {
				const f = focusables(), i = f.indexOf(document.activeElement);
				if (e.shiftKey && i <= 0) { e.preventDefault(); f[f.length - 1].focus(); }
				else if (!e.shiftKey && i === f.length - 1) { e.preventDefault(); f[0].focus(); }
			}
		});
		matchMedia('(min-width: 960px)').addEventListener('change', e => { if (e.matches) close(false); });
	}

	/* ---------- Marquee (M1): pause off-screen and in hidden tabs ---------- */
	$$('.marquee').forEach(m => {
		let visible = true;
		const sync = () => m.classList.toggle('is-paused', !visible || document.hidden);
		inView(m, v => { visible = v; sync(); }, { threshold: 0 });
		document.addEventListener('visibilitychange', sync);
	});

	/* ---------- V4 orchestration (M3): dot travels node 1 to 6 ---------- */
	const orch = $('#orch');
	if (orch && !reduce) {
		const plot = $('.orch__plot', orch), dot = $('.orch__dot', orch);
		const nodes = $$('.orch__node', orch), items = $$('.orch__list li', orch);
		let route = [];
		try { route = JSON.parse(orch.dataset.route || '[]'); } catch (e) { route = []; }
		// Split the route into node-to-node legs.
		const legs = [];
		let leg = [];
		route.forEach(p => {
			leg.push(p);
			if (p[2] >= 0 && leg.length > 1) { legs.push(leg); leg = [p]; }
		});
		const SEG = 1400, PAUSE = 2000, LOOPS = 3;
		const total = legs.length * SEG + PAUSE;
		let t0 = 0, elapsed = 0, running = false, loops = 0, raf = 0, lastHit = -1;
		const hit = n => {
			if (n === lastHit) return;
			lastHit = n;
			nodes.forEach((el, i) => el.classList.toggle('is-hit', i <= n));
			items.forEach((el, i) => el.classList.toggle('is-hit', i === n));
		};
		const pointAt = (lg, f) => {
			const w = plot.clientWidth, h = plot.clientHeight;
			const pts = lg.map(p => [p[0] / 100 * w, p[1] / 100 * h]);
			let len = 0;
			const segs = [];
			for (let i = 1; i < pts.length; i++) { const d = Math.hypot(pts[i][0] - pts[i - 1][0], pts[i][1] - pts[i - 1][1]); segs.push(d); len += d; }
			let target = f * len;
			for (let i = 0; i < segs.length; i++) {
				if (target <= segs[i] || i === segs.length - 1) {
					const k = segs[i] ? Math.min(1, target / segs[i]) : 1;
					return [pts[i][0] + (pts[i + 1][0] - pts[i][0]) * k, pts[i][1] + (pts[i + 1][1] - pts[i][1]) * k];
				}
				target -= segs[i];
			}
			return pts[pts.length - 1];
		};
		const frame = now => {
			if (!running) return;
			elapsed = now - t0;
			if (elapsed >= total) {
				loops++;
				if (loops >= LOOPS) { stop(true); return; }
				t0 = now; elapsed = 0; lastHit = -1;
			}
			const k = Math.floor(elapsed / SEG);
			if (k < legs.length) {
				const f = (elapsed % SEG) / SEG;
				const e = f < .5 ? 2 * f * f : 1 - Math.pow(-2 * f + 2, 2) / 2;
				const p = pointAt(legs[k], e);
				dot.style.left = p[0] + 'px'; dot.style.top = p[1] + 'px';
				hit(k);
			} else {
				const p = pointAt(legs[legs.length - 1], 1);
				dot.style.left = p[0] + 'px'; dot.style.top = p[1] + 'px';
				hit(legs.length);
			}
			raf = requestAnimationFrame(frame);
		};
		const start = () => {
			if (running || loops >= LOOPS || !legs.length || !plot.clientWidth || document.hidden) return;
			running = true; dot.hidden = false;
			t0 = performance.now() - elapsed;
			raf = requestAnimationFrame(frame);
		};
		const stop = (done) => {
			running = false; cancelAnimationFrame(raf);
			if (done) { dot.hidden = true; nodes.forEach(el => el.classList.remove('is-hit')); items.forEach(el => el.classList.remove('is-hit')); }
		};
		let vis = false;
		inView(orch, v => { vis = v; v ? start() : stop(false); }, { threshold: 0.35 });
		document.addEventListener('visibilitychange', () => (document.hidden ? stop(false) : vis && start()));
	}

	/* ---------- V11 weekly report feed (M4) ---------- */
	const feed = $('#feed');
	if (feed && !reduce) {
		const ROWS = [
			['PA', 'y', 'Partner, accounting firm · UK', 'linkedin', 'Happy to talk after month-end.', 'Warm', 'warm'],
			['HO', 't', 'Head of Ops, PropTech', 'mail', 'Can you do Tuesday?', 'Booked', 'ok'],
			['VE', 's', 'VP Engineering, SaaS', 'linkedin', 'What does a pilot look like?', 'Replied', 'replied'],
			['FD', 'y', 'Founder, design studio', 'phone', 'Call me back next week.', 'Call back', 'replied'],
			['MP', 'y', 'Managing Partner, CPA firm', 'mail', 'Thursday works.', 'Booked', 'ok'],
			['HD', 't', 'Head of Data, fintech', 'linkedin', 'Send me the migration example.', 'Replied', 'replied'],
			['FS', 's', 'Founder, SaaS', 'mail', 'Not this quarter. Try me in March.', 'Not now · follow-up set', 'sent'],
			['CT', 'y', 'CTO, IT services', 'phone', 'Who else have you done this for?', 'Warm', 'warm']
		];
		let i = 0, visible = false, hover = false;
		const tick = () => {
			if (!visible || hover || document.hidden) return;
			const r = ROWS[i % ROWS.length]; i++;
			const li = document.createElement('li');
			li.className = 'is-new';
			li.innerHTML = `<span class="av av--${r[1]}" style="--s:30px" aria-hidden="true">${esc(r[0])}</span><div class="feed__txt"><b>${esc(r[2])}</b><span>${ico(r[3], 14)}“${esc(r[4])}”</span></div><span class="st st--${r[6]}">${esc(r[5])}</span>`;
			feed.prepend(li);
			const last = feed.lastElementChild;
			if (feed.children.length > 4 && last) last.remove();
		};
		inView(feed, v => (visible = v), { threshold: 0.2 });
		const box = feed.closest('.mock') || feed;
		box.addEventListener('mouseenter', () => (hover = true));
		box.addEventListener('mouseleave', () => (hover = false));
		box.addEventListener('focusin', () => (hover = true));
		box.addEventListener('focusout', () => (hover = false));
		setInterval(tick, 5000);
	}

	/* ---------- V12 chart: phase cards highlight their months (M5) ---------- */
	$$('.phases[data-chart]').forEach(ph => {
		const chart = document.getElementById(ph.dataset.chart);
		if (!chart) return;
		const MONTHS = [[1], [2], [3, 4, 5, 6]];
		const cols = $$('.chart__col', chart), brackets = $$('.ph', chart);
		$$('.tl', ph).forEach((li, k) => {
			li.tabIndex = 0;
			const on = () => {
				chart.classList.add('is-hl');
				cols.forEach(c => c.classList.toggle('is-on', MONTHS[k].includes(+c.dataset.m)));
				brackets.forEach((b, j) => b.classList.toggle('is-on', j === k));
				$$('.tl', ph).forEach((x, j) => x.classList.toggle('is-on', j === k));
			};
			const off = () => {
				chart.classList.remove('is-hl');
				cols.forEach(c => c.classList.remove('is-on'));
				brackets.forEach(b => b.classList.remove('is-on'));
				li.classList.remove('is-on');
			};
			li.addEventListener('mouseenter', on); li.addEventListener('focus', on);
			li.addEventListener('mouseleave', off); li.addEventListener('blur', off);
		});
	});

	/* ---------- Services tab rail (M9) ---------- */
	const rail = $('#tabrail');
	if (rail) {
		const links = $$('a', rail);
		const secs = links.map(a => document.getElementById(a.getAttribute('href').slice(1))).filter(Boolean);
		const inner = $('.tabrail__in', rail);
		let cur = null;
		const upd = () => {
			const top = parseFloat(getComputedStyle(rail).top) || 0;
			rail.classList.toggle('is-stuck', rail.getBoundingClientRect().top <= top + 1 && scrollY > 50);
			let active = null;
			secs.forEach(s => { if (s.getBoundingClientRect().top <= 180) active = s; });
			const last = secs[secs.length - 1];
			if (active === last && last.getBoundingClientRect().bottom < 120) active = null;
			if (active !== cur) {
				cur = active;
				links.forEach(a => {
					const on = active && a.getAttribute('href') === '#' + active.id;
					a.classList.toggle('is-on', !!on);
					if (on) { a.setAttribute('aria-current', 'true'); if (inner.scrollWidth > inner.clientWidth) inner.scrollTo({ left: a.offsetLeft - 16, behavior: reduce ? 'auto' : 'smooth' }); }
					else a.removeAttribute('aria-current');
				});
			}
		};
		addEventListener('scroll', upd, { passive: true });
		addEventListener('resize', upd);
		upd();
	}

	/* ---------- V15 market clocks ---------- */
	const clocks = $$('.clock[data-tz]');
	if (clocks.length && window.Intl) {
		const draw = () => clocks.forEach(c => {
			try {
				const tz = c.dataset.tz;
				const parts = new Intl.DateTimeFormat('en-GB', { timeZone: tz, hour: '2-digit', minute: '2-digit', hourCycle: 'h23', weekday: 'short' }).formatToParts(new Date());
				const get = t => (parts.find(p => p.type === t) || {}).value;
				const h = +get('hour'), m = get('minute'), wd = get('weekday');
				$('.clock__t', c).textContent = String(h).padStart(2, '0') + ':' + m;
				const open = !['Sat', 'Sun'].includes(wd) && h >= 9 && h < 18;
				$('.clock__st', c).innerHTML = open ? '<span class="st st--ok">Business hours</span>' : '<span class="st st--sent">After hours</span>';
			} catch (e) { /* keep the server-rendered time */ }
		});
		draw();
		setInterval(draw, 30000);
	}

	/* ---------- Team cards: tilt, light and profile pop-up (§4.14, M6) ---------- */
	const teamGrid = $('#teamGrid');
	if (teamGrid) {
		if (fine && !reduce) {
			teamGrid.addEventListener('pointermove', e => {
				const c = e.target.closest('.tcard'); if (!c) return;
				const r = c.getBoundingClientRect();
				const x = (e.clientX - r.left) / r.width - 0.5, y = (e.clientY - r.top) / r.height - 0.5;
				c.style.setProperty('--mx', (e.clientX - r.left) + 'px');
				c.style.setProperty('--my', (e.clientY - r.top) + 'px');
				c.style.transform = `perspective(900px) rotateX(${(-y * 12).toFixed(2)}deg) rotateY(${(x * 12).toFixed(2)}deg)`;
			});
			teamGrid.addEventListener('pointerout', e => {
				const c = e.target.closest('.tcard');
				if (c && !c.contains(e.relatedTarget)) c.style.transform = '';
			});
		}
		const modal = $('#profileModal'), body = $('#profileBody');
		let opener = null;
		teamGrid.addEventListener('click', e => {
			const c = e.target.closest('.tcard'); if (!c || !modal || !body) return;
			const d = c.dataset;
			const ph = $('.tcard__photo', c);
			const pic = d.photo ? `<img src="${esc(d.photo)}" alt="${esc(d.name)}">` : (ph ? ph.innerHTML : '');
			const ask = (d.ask || '').split('|').filter(Boolean);
			body.innerHTML = `<div class="profile"><div class="profile__pic">${pic}</div><div class="profile__txt">`
				+ `<h3 id="pmName">${esc(d.name)}</h3>`
				+ (d.role ? `<p class="profile__role">${esc(d.role)}</p>` : '')
				+ (d.tz ? `<div><p class="mono-label">Time zone</p><p>${esc(d.tz)}</p></div>` : '')
				+ (d.bio ? `<p class="profile__bio">${esc(d.bio)}</p>` : '')
				+ (ask.length ? `<div><p class="mono-label">Ask me about</p><div class="profile__tags">${ask.map(a => `<span>${esc(a)}</span>`).join('')}</div></div>` : '')
				+ (d.li ? `<div><a class="btn btn--secondary btn--sm" href="${esc(d.li)}" target="_blank" rel="noopener">LinkedIn profile ${ico('arrow-up-right', 16, 'btn__ic')}</a></div>` : '')
				+ `</div></div>`;
			opener = c;
			c.style.transform = '';
			if (typeof modal.showModal === 'function') modal.showModal(); else modal.setAttribute('open', '');
			const x = $('.pmodal__x', modal); if (x) x.focus();
		});
		if (modal) {
			const closeModal = () => { if (typeof modal.close === 'function') modal.close(); else modal.removeAttribute('open'); };
			modal.addEventListener('click', e => { if (e.target === modal || e.target.closest('[data-close]')) closeModal(); });
			modal.addEventListener('close', () => { if (opener) opener.focus(); });
		}
	}

	/* ---------- Forms (§4.13) ---------- */
	const errIco = ico('alert', 14);
	const fieldOf = el => el.closest('fieldset.field') || el.closest('.field') || el.parentNode;
	function clearErr(el) {
		const f = el.matches('fieldset') ? el : fieldOf(el);
		const msg = $('.ferr', f);
		if (msg) msg.remove();
		const ctrl = el.matches('fieldset') ? el : el;
		ctrl.removeAttribute('aria-invalid');
		if (ctrl.dataset.desc !== undefined) {
			if (ctrl.dataset.desc) ctrl.setAttribute('aria-describedby', ctrl.dataset.desc); else ctrl.removeAttribute('aria-describedby');
		}
	}
	function setErr(el, text) {
		clearErr(el);
		const f = el.matches('fieldset') ? el : fieldOf(el);
		const id = (el.id || el.name || 'f' + Math.random().toString(36).slice(2, 7)) + '-err';
		const p = document.createElement('p');
		p.className = 'ferr'; p.id = id; p.innerHTML = errIco + '<span>' + esc(text) + '</span>';
		f.appendChild(p);
		el.setAttribute('aria-invalid', 'true');
		if (el.dataset.desc === undefined) el.dataset.desc = el.getAttribute('aria-describedby') || '';
		el.setAttribute('aria-describedby', (el.dataset.desc ? el.dataset.desc + ' ' : '') + id);
	}
	function validate(scope) {
		let first = null;
		$$('[data-req]', scope).forEach(el => {
			if (el.closest('[hidden]')) return;
			let msg = '';
			const v = (el.value || '').trim();
			if (el.type === 'checkbox') { if (!el.checked) msg = 'Tick this box to continue.'; }
			else if (!v) msg = 'Please fill this in.';
			else if (el.type === 'email' && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v)) msg = 'Enter a valid email address.';
			else if (el.type === 'url' && !/^(https?:\/\/)?[^\s/]+\.[^\s]{2,}/i.test(v)) msg = 'Enter a full link, for example https://…';
			if (msg) { setErr(el, msg); first = first || el; } else clearErr(el);
		});
		$$('[data-req-group]', scope).forEach(fs => {
			if (fs.closest('[hidden]')) return;
			if (!$('input:checked', fs)) { setErr(fs, 'Choose one option.'); first = first || $('input', fs); }
			else clearErr(fs);
		});
		$$('input[type=url]:not([data-req])', scope).forEach(el => {
			const v = el.value.trim();
			if (v && !el.closest('[hidden]') && !/^(https?:\/\/)?[^\s/]+\.[^\s]{2,}/i.test(v)) { setErr(el, 'Enter a full link, for example https://…'); first = first || el; }
		});
		return first;
	}
	document.addEventListener('input', e => { if (e.target.closest && e.target.closest('form.form') && e.target.getAttribute('aria-invalid')) clearErr(e.target); });
	document.addEventListener('change', e => {
		const fs = e.target.closest && e.target.closest('fieldset[aria-invalid]');
		if (fs) clearErr(fs);
		if (e.target.getAttribute && e.target.getAttribute('aria-invalid') && e.target.type === 'checkbox') clearErr(e.target);
	});
	const strip = s => s.replace(/\s*\(optional\)\s*$/i, '').replace(/\s+/g, ' ').trim();
	function collect(form) {
		const out = [], groups = {}, order = [];
		$$('input, select, textarea', form).forEach(el => {
			if (['button', 'submit', 'hidden'].includes(el.type) || el.name === 'gb_hp' || el.closest('[hidden]')) return;
			const fs = el.closest('fieldset.field');
			const legend = fs && $('.lbl', fs) ? strip($('.lbl', fs).textContent) : '';
			const own = el.labels && el.labels[0] ? strip(el.labels[0].textContent) : (el.getAttribute('aria-label') || el.name || el.id);
			const key = el.dataset.key || (el.type === 'checkbox' || el.type === 'radio' ? legend || own : own);
			if (el.type === 'checkbox' || el.type === 'radio') {
				if (!el.checked) return;
				if (!groups[key]) { groups[key] = []; order.push(key); }
				groups[key].push(el.value && el.value !== 'on' ? el.value : 'Yes');
				return;
			}
			const v = (el.value || '').trim();
			if (v) out.push([key, v]);
		});
		order.forEach(k => out.push([k, groups[k].join(', ')]));
		return out;
	}
	function send(form, type, extra) {
		const fields = collect(form).concat(extra || []);
		fields.push(['Page', location.href]);
		const fd = new FormData();
		fd.append('action', 'gb_lead');
		fd.append('nonce', cfg.nonce || '');
		fd.append('form', type);
		fd.append('fields', JSON.stringify(fields));
		const hp = form.querySelector('[name=gb_hp]');
		fd.append('gb_hp', hp ? hp.value : '');
		return fetch(cfg.ajax || '/wp-admin/admin-ajax.php', { method: 'POST', body: fd, credentials: 'same-origin' })
			.then(r => r.json().catch(() => ({ success: false })).then(j => {
				if (!r.ok || !j.success) throw new Error((j.data && j.data.message) || 'Something went wrong. Please email us instead.');
				return j;
			}));
	}
	function busy(btn, on) {
		if (!btn) return;
		if (on) {
			btn.dataset.html = btn.innerHTML;
			btn.style.minWidth = btn.offsetWidth + 'px';
			btn.disabled = true;
			btn.setAttribute('aria-busy', 'true');
			btn.innerHTML = '<span class="spin" aria-hidden="true"></span><span class="btn__label">Sending…</span>';
		} else {
			btn.disabled = false;
			btn.removeAttribute('aria-busy');
			if (btn.dataset.html) btn.innerHTML = btn.dataset.html;
			btn.style.minWidth = '';
		}
	}
	function showErr(er, msg) { if (er) { er.textContent = msg; er.hidden = false; } }
	function done(form, panel) {
		form.hidden = true;
		panel.hidden = false;
		const h = $('h3', panel);
		panel.scrollIntoView({ block: 'center', behavior: reduce ? 'auto' : 'smooth' });
		if (h) h.focus({ preventScroll: true });
	}
	function wire(form, type, panel, before) {
		if (!form || !panel) return;
		form.addEventListener('submit', e => {
			e.preventDefault();
			const er = $('.err', form);
			const bad = validate(form);
			if (bad) { showErr(er, 'Please check the highlighted fields.'); bad.focus(); return; }
			if (er) er.hidden = true;
			const btn = form.querySelector('[type=submit]');
			busy(btn, true);
			send(form, type)
				.then(() => { if (before) before(); done(form, panel); })
				.catch(err => showErr(er, err.message))
				.finally(() => busy(btn, false));
		});
	}

	// Book a call (shown when no booking link is set): time zone from the browser.
	const callForm = $('#callForm');
	if (callForm) {
		const tzSel = $('#c-tz');
		try {
			const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
			const MAP = [[/^America\/(New_York|Detroit|Toronto|Montreal|Indiana|Kentucky)/, 'ET'], [/^America\/(Chicago|Winnipeg|Mexico_City)/, 'CT'], [/^America\/(Denver|Phoenix|Edmonton|Boise)/, 'MT'], [/^America\/(Los_Angeles|Vancouver|Tijuana)/, 'PT'], [/^Europe\/(London|Belfast)/, 'UK'], [/^Asia\/Dubai/, 'UAE'], [/^Australia\/(Sydney|Melbourne|Brisbane|Canberra|Hobart)/, 'AEST/AEDT'], [/^Asia\/(Kolkata|Calcutta)/, 'IST']];
			const hitTz = MAP.find(m => m[0].test(tz));
			if (tzSel) tzSel.value = hitTz ? hitTz[1] : (tz ? 'Other' : '');
			if (tz) callForm.dataset.tz = tz;
		} catch (e) { /* leave it for the visitor */ }
	}
	wire(callForm, 'call', $('#callDone'));

	const msgForm = $('#msgForm');
	wire(msgForm, 'message', $('#msgDone'));
	const msgAgain = $('#msgAgain');
	if (msgAgain && msgForm) msgAgain.addEventListener('click', () => { msgForm.reset(); msgForm.hidden = false; $('#msgDone').hidden = true; $('input:not([type=radio]):not([name=gb_hp])', msgForm).focus(); });

	const joinForm = $('#joinForm');
	wire(joinForm, 'join', $('#joinDone'), () => {
		const n = ($('#j-name').value || '').trim().split(/\s+/)[0];
		const s = $('#joinDone .done__name'); if (s) s.textContent = n ? ', ' + n : '';
	});
	// "Apply for this role" preselects the role in the form.
	$$('.role__apply[data-chip]').forEach(a => a.addEventListener('click', () => {
		if (!joinForm) return;
		const r = $$('input[name="j-role"]', joinForm).find(x => x.value === a.dataset.chip);
		if (r) { r.checked = true; r.dispatchEvent(new Event('change', { bubbles: true })); }
	}));

	// Copy email
	const copy = $('#copyEmail');
	if (copy) copy.addEventListener('click', () => {
		const t = copy.dataset.email || cfg.email || '';
		const fallback = () => {
			const ta = document.createElement('textarea'); ta.value = t; ta.setAttribute('readonly', ''); ta.style.position = 'fixed'; ta.style.opacity = '0';
			document.body.appendChild(ta); ta.select();
			let ok = false; try { ok = document.execCommand('copy'); } catch (e) { ok = false; }
			ta.remove();
			return ok ? Promise.resolve() : Promise.reject();
		};
		(navigator.clipboard && window.isSecureContext ? navigator.clipboard.writeText(t) : fallback())
			.then(() => toast('Email copied'), () => fallback().then(() => toast('Email copied'), () => toast(t)));
	});

	/* ---------- Find a partner: 3-step brief (#matchWiz) ---------- */
	const mw = $('#matchWiz');
	if (mw) {
		const steps = $$('.wstep', mw), bars = $$('.wiz__bars i', mw), labels = $$('.wiz__labels span', mw);
		const err = $('.err', mw), back = $('[data-back]', mw), next = $('[data-next]', mw), status = $('#wizStatus');
		const HINTS = ['Step 1 of 3', 'Rough answers are fine', 'Only your shortlist sees this'];
		let cur = 0;
		const catInput = () => $('input[name=cat]:checked', mw);
		const syncCond = () => {
			const c = catInput(), k = c ? c.dataset.cat : '';
			$$('[data-show-if]', mw).forEach(el => (el.hidden = el.dataset.showIf !== k));
		};
		const val = sel => { const el = $(sel, mw); return el ? el.value.trim() : ''; };
		const checked = name => $$(`input[name="${name}"]:checked`, mw).filter(x => !x.closest('[hidden]')).map(x => x.value);
		const sum = () => {
			const set = (id, t, empty) => { const el = document.getElementById(id); if (!el) return; el.textContent = t || empty; el.classList.toggle('empty', !t); };
			const c = catInput();
			set('sum-cat', c ? (c.dataset.cat === 'other' && val('#m-other') ? val('#m-other') : c.value) : '', 'Not chosen yet');
			set('sum-svc', $$('.svc input:checked', mw).filter(x => !x.closest('[hidden]')).map(x => x.value).join(', '), '—');
			set('sum-det', [val('#m-tools'), val('#m-country'), checked('m-budget').map(b => b + '/mo').join(''), checked('m-when').join('')].filter(Boolean).join(' · '), '—');
			set('sum-co', [val('#m-co'), val('#m-name')].filter(Boolean).join(' · '), '—');
		};
		const show = (i, focus) => {
			cur = i;
			steps.forEach((s, j) => s.classList.toggle('is-on', j === i));
			bars.forEach((b, j) => { b.classList.toggle('is-done', j < i); b.classList.toggle('is-cur', j === i); });
			labels.forEach((l, j) => l.classList.toggle('is-cur', j === i));
			back.hidden = i === 0;
			$('.btn__label', next).textContent = i === steps.length - 1 ? 'Send brief' : 'Continue';
			err.hidden = true;
			const h = $('#wizHint'); if (h) h.textContent = HINTS[i] || '';
			if (status) status.textContent = 'Step ' + (i + 1) + ' of ' + steps.length + ': ' + $('legend', steps[i]).textContent;
			if (focus) { const f = $('input:not([type=hidden]):not([tabindex="-1"]), select, textarea', steps[i]); if (f) f.focus(); }
		};
		const check = i => {
			if (i === 0 && !catInput()) { const f = $('input[name=cat]', mw); return { msg: 'Choose what you need help with.', el: f }; }
			const bad = validate(steps[i]);
			if (bad) return { msg: 'Please check the highlighted fields.', el: bad };
			return null;
		};
		['input', 'change'].forEach(ev => mw.addEventListener(ev, () => { syncCond(); sum(); }));
		back.addEventListener('click', () => show(Math.max(0, cur - 1), true));
		mw.addEventListener('submit', e => {
			e.preventDefault();
			const x = check(cur);
			if (x) { showErr(err, x.msg); if (x.el) x.el.focus(); return; }
			if (cur < steps.length - 1) { show(cur + 1, true); return; }
			busy(next, true);
			send(mw, 'brief')
				.then(() => {
					const n = val('#m-name').split(/\s+/)[0];
					$('#ty-name').textContent = n ? ', ' + n : '';
					$('#ty-email').textContent = val('#m-email');
					done(mw, $('#briefDone'));
				})
				.catch(e2 => showErr(err, e2.message))
				.finally(() => { busy(next, false); $('.btn__label', next).textContent = 'Send brief'; });
		});
		const again = $('#briefAgain');
		if (again) again.addEventListener('click', () => { mw.reset(); syncCond(); sum(); show(0); mw.hidden = false; $('#briefDone').hidden = true; $('input[name=cat]', mw).focus(); });
		syncCond(); sum(); show(0);

		const hb = $('#heroBrief');
		if (hb) hb.addEventListener('submit', e => {
			e.preventDefault();
			const o = $('#hb-svc').selectedOptions[0];
			const r = $(`input[name=cat][data-cat="${o.dataset.cat}"]`, mw);
			if (r) r.checked = true;
			syncCond();
			$$('.svc input', mw).forEach(c => (c.checked = false));
			const chip = $$('.svc input', mw).find(c => c.value === o.dataset.chip && !c.closest('[hidden]'));
			if (chip) chip.checked = true;
			const country = $('#m-country'); if (country) country.value = $('#hb-country').value;
			sum(); show(1);
			$('#brief').scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
			setTimeout(() => { const f = $('#m-tools'); if (f) f.focus({ preventScroll: true }); }, reduce ? 0 : 500);
		});
	}

	/* ---------- Sentence selects size to the chosen word ---------- */
	const sels = $$('.sentence__sel select');
	if (sels.length) {
		const cv = document.createElement('canvas').getContext('2d');
		const fit = sel => {
			const cs = getComputedStyle(sel);
			cv.font = cs.fontWeight + ' ' + cs.fontSize + ' ' + cs.fontFamily;
			const t = sel.selectedOptions[0] ? sel.selectedOptions[0].text : '';
			const w = cv.measureText(t).width;
			if (w) sel.style.width = Math.ceil(w + 32) + 'px';
		};
		sels.forEach(s => { fit(s); s.addEventListener('change', () => fit(s)); });
		if (document.fonts && document.fonts.ready) document.fonts.ready.then(() => sels.forEach(fit));
	}
})();
