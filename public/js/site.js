(() => {
  const $ = (s, el = document) => el.querySelector(s), $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const calm = matchMedia('(prefers-reduced-motion:reduce)').matches;

  // Header and phone menu
  const head = $('.head'), burger = $('.burger'), nav = $('.nav');
  const lift = () => head.classList.toggle('up', scrollY > 8);
  addEventListener('scroll', lift, { passive: true }); lift();
  const menu = open => { nav.classList.toggle('open', open); burger.setAttribute('aria-expanded', open); };
  burger.onclick = () => menu(!nav.classList.contains('open'));
  addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('open')) { menu(false); burger.focus(); } });

  // Things rise into place as they come into view
  const seen = new IntersectionObserver(list => list.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('seen'); seen.unobserve(e.target); }
  }), { rootMargin: '0px 0px -8% 0px' });
  $$('.band h2, .band > .wrap > .lead, .sch > li, .news2 li, .shelf article, .steps > div, .quote, .posts article, .plan, .group .feats li, .appx > *, .facts > div, details, .flow, .call .wrap > div').forEach(el => {
    if (el.closest('.trip, .panel, .done')) return;
    el.dataset.in = '';
    el.style.setProperty('--d', Math.min([...el.parentElement.children].indexOf(el), 6));
    seen.observe(el);
  });

  // Drawn screens only move while they are on show
  const live = new IntersectionObserver(list => list.forEach(e => e.target.classList.toggle('live', e.isIntersecting)), { threshold: .25 });
  $$('.pc, .demo').forEach(el => live.observe(el));

  // The exam clock runs
  const clocks = $$('[data-clock]');
  if (clocks.length && !calm) setInterval(() => clocks.forEach(c => {
    if (!c.closest('.live')) return;
    const s = c.dataset.clock = (+c.dataset.clock || 1459) - 1;
    c.textContent = `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`;
  }), 1000);

  // The report card and phone lean a little towards the pointer
  const hero = $('.hero');
  if (hero && !calm && matchMedia('(pointer:fine)').matches) {
    const sheet = $('.sheet', hero), phone = $('.phone', hero);
    hero.onpointermove = e => {
      const x = e.clientX / innerWidth - .5, y = e.clientY / innerHeight - .5;
      [[sheet, -14], [phone, 22]].forEach(([el, n]) => { el.style.setProperty('--x', x * n + 'px'); el.style.setProperty('--y', y * n + 'px'); });
    };
  }

  // "Follow one score": wide screens keep the picture still while the text scrolls
  const trip = $('.trip');
  if (trip) {
    const legs = $$('.legs li', trip), scenes = legs.map(l => $('.scene', l)), pin = $('.pin', trip), wide = matchMedia('(min-width:900px) and (min-height:600px)');
    const place = () => {
      trip.classList.toggle('pinned', wide.matches);
      scenes.forEach((s, i) => (wide.matches ? pin : legs[i]).append(s));
      if (wide.matches) show(0);
    };
    const show = i => legs.forEach((l, n) => { l.classList.toggle('now', n === i); scenes[n].classList.toggle('now', n === i); });
    const mid = new IntersectionObserver(list => list.forEach(e => { if (wide.matches && e.isIntersecting) show(legs.indexOf(e.target)); }), { rootMargin: '-48% 0px -48% 0px' });
    const each = new IntersectionObserver(list => list.forEach(e => { if (!wide.matches && e.isIntersecting) e.target.classList.add('now'); }), { threshold: .35 });
    legs.forEach(l => mid.observe(l)); scenes.forEach(s => each.observe(s));
    wide.addEventListener('change', place); place();
  }

  // Role tabs. Without JavaScript every list is simply shown.
  const tabs = $$('[role=tab]');
  const choose = tab => tabs.forEach(t => {
    const on = t === tab;
    t.setAttribute('aria-selected', on);
    t.tabIndex = on ? 0 : -1;
    document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
  });
  tabs.forEach((t, i) => {
    t.onclick = () => choose(t);
    t.onkeydown = e => {
      const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
      if (!step) return;
      const next = tabs[(i + step + tabs.length) % tabs.length];
      choose(next); next.focus();
    };
  });
  if (tabs.length) choose(tabs[0]);

  // Offline exam: visitors cut the internet and the answers keep coming
  const demo = $('#demo');
  if (demo) {
    const btn = $('.try button', demo), say = $('.try p', demo), pcs = $$('.mini', demo).map(el => ({ el, b: $('b', el), n: +$('b', el).dataset.count }));
    btn.onclick = () => {
      const off = demo.dataset.net === 'on';
      demo.dataset.net = off ? 'off' : 'on';
      demo.classList.toggle('back', !off);
      btn.setAttribute('aria-pressed', off);
      btn.textContent = off ? 'Bring the internet back' : 'Cut the internet';
      say.textContent = off ? 'The internet is off. Students are still writing.' : 'Back online. The results go up to the portal.';
      if (off) pcs.forEach((p, i) => { p.n = [22, 17, 25][i]; });
    };
    if (!calm) setInterval(() => {
      if (!demo.classList.contains('live') || document.hidden) return;
      const p = pcs[Math.floor(Math.random() * pcs.length)];
      if (p.n < 40) p.n++;
      p.b.textContent = p.n; $('em', p.el).style.setProperty('--w', p.n / 40);
    }, 900);
  }

  // Find your school
  const find = $('#find');
  if (find) {
    const rows = $$('[data-school]'), none = $('#none');
    find.oninput = () => {
      const words = find.value.toLowerCase().split(/\s+/).filter(Boolean);
      let shown = 0;
      rows.forEach(r => { r.hidden = !words.every(w => r.dataset.school.includes(w)); shown += !r.hidden; });
      none.hidden = shown > 0;
    };
  }

  // Features: search, filter by role, and mark the section being read
  const sift = $('.sift');
  if (sift) {
    sift.hidden = false;
    const box = $('input', sift), who = $$('[data-who]', sift), rows = $$('.group li'), groups = $$('.group'), links = $$('.jump a');
    const apply = () => {
      const words = box.value.toLowerCase().split(/\s+/).filter(Boolean), role = who.find(b => b.getAttribute('aria-pressed') === 'true').dataset.who;
      let shown = 0;
      rows.forEach(r => {
        r.hidden = !(words.every(w => r.dataset.f.includes(w)) && (!role || r.dataset.who.split(' ').includes(role)));
        if (!r.hidden) { shown++; r.classList.add('seen'); }
      });
      groups.forEach((g, i) => { g.hidden = !$('li:not([hidden])', g); links[i].hidden = g.hidden; $('h2', g).classList.add('seen'); });
      $('#nofeat').hidden = shown > 0;
    };
    box.oninput = apply;
    who.forEach(b => { b.onclick = () => { who.forEach(o => o.setAttribute('aria-pressed', o === b)); apply(); }; });
    const spy = new IntersectionObserver(list => list.forEach(e => {
      if (!e.isIntersecting) return;
      links.forEach(a => a.classList.toggle('at', a.hash === '#' + e.target.id));
      const a = links.find(l => l.classList.contains('at')), bar = a?.parentElement;
      if (bar) bar.scrollTo({ left: a.offsetLeft - bar.clientWidth / 2 + a.clientWidth / 2, behavior: calm ? 'auto' : 'smooth' });
    }), { rootMargin: '-30% 0px -60% 0px' });
    groups.forEach(g => spy.observe(g));
  }

  // The enquiry form asks for school details only when a demo is wanted
  const kinds = $$('input[name=kind]');
  const sync = () => {
    const demo = kinds.find(k => k.checked)?.value === 'demo';
    $$('[data-demo]').forEach(el => { el.hidden = !demo; });
  };
  kinds.forEach(k => { k.onchange = sync; });
  if (kinds.length) sync();

  // One press is enough
  $$('form').forEach(f => f.addEventListener('submit', () => {
    const b = $('button:not([type=button])', f);
    if (b) setTimeout(() => { b.disabled = true; b.textContent = 'Sending'; });
  }));
  addEventListener('pageshow', e => { if (e.persisted) location.reload(); });
})();
