(() => {
  const $ = (s, el = document) => el.querySelector(s), $$ = (s, el = document) => [...el.querySelectorAll(s)];
  const calm = matchMedia('(prefers-reduced-motion:reduce)').matches;

  // Header and phone menu
  const head = $('.head'), burger = $('.burger'), nav = $('.nav');
  const bar = $('.progress'), top = $('.totop');
  const lift = () => {
    head.classList.toggle('up', scrollY > 8);
    top.classList.toggle('on', scrollY > innerHeight);
    bar.style.setProperty('--p', Math.min(scrollY / Math.max(document.documentElement.scrollHeight - innerHeight, 1), 1));
  };
  addEventListener('scroll', lift, { passive: true }); lift();
  const menu = open => { nav.classList.toggle('open', open); burger.setAttribute('aria-expanded', open); };
  burger.onclick = () => menu(!nav.classList.contains('open'));
  addEventListener('keydown', e => { if (e.key === 'Escape' && nav.classList.contains('open')) { menu(false); burger.focus(); } });

  // The Explore menu
  const more = $('.drop>button');
  if (more) {
    const show = open => more.setAttribute('aria-expanded', open);
    more.onclick = () => show(more.getAttribute('aria-expanded') !== 'true');
    addEventListener('pointerdown', e => { if (!e.target.closest('.drop')) show(false); });
    more.parentElement.addEventListener('focusout', e => { if (e.relatedTarget && !more.parentElement.contains(e.relatedTarget)) show(false); });
    more.parentElement.addEventListener('keydown', e => {
      if (e.key === 'Escape' && more.getAttribute('aria-expanded') === 'true') { e.stopPropagation(); show(false); more.focus(); }
    });
  }

  // Headlines arrive word by word
  $$('.hero h1, .page h1').forEach(h => {
    if (h.children.length) return;
    const words = h.textContent.trim().split(/\s+/);
    h.replaceChildren(...words.flatMap((w, n) => {
      const box = document.createElement('span'), word = document.createElement('i');
      box.className = 'w'; word.textContent = w; word.style.setProperty('--n', n); box.append(word);
      return n ? [' ', box] : [box];
    }));
  });

  // "Made for ..." goes through the roles twice, then rests
  const role = $('[data-words]');
  if (role && !calm) {
    const words = JSON.parse(role.dataset.words);
    let n = 0;
    const turn = words.length > 1 && setInterval(() => {
      if (document.hidden) return;
      n++;
      role.classList.add('out');
      setTimeout(() => {
        role.textContent = words[n % words.length];
        role.classList.replace('out', 'in');
        role.offsetWidth;
        role.classList.remove('in');
      }, 260);
      if (n >= words.length * 2) clearInterval(turn);
    }, 2200);
  }

  // The moving list of features can be paused
  const ribbon = $('#ribbon');
  if (ribbon) {
    const b = $('button', ribbon);
    b.onclick = () => { const still = ribbon.classList.toggle('still'); b.setAttribute('aria-pressed', still); };
  }

  // Numbers count up once
  const count = new IntersectionObserver(list => list.forEach(e => {
    if (!e.isIntersecting) return;
    count.unobserve(e.target);
    const el = e.target, end = +el.textContent, from = el.dataset.up === 'from' ? 100 : 0, start = performance.now();
    const step = now => {
      const t = Math.min((now - start) / 1300, 1);
      el.textContent = Math.round(from + (end - from) * (1 - (1 - t) ** 3));
      if (t < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  }), { threshold: .6 });
  if (!calm) $$('[data-up]').forEach(el => count.observe(el));

  // Cards lean towards the pointer, and light follows it
  if (!calm && matchMedia('(pointer:fine)').matches) {
    $$('.tilt').forEach(el => {
      el.onpointermove = e => {
        const r = el.getBoundingClientRect(), x = (e.clientX - r.left) / r.width - .5, y = (e.clientY - r.top) / r.height - .5;
        el.style.setProperty('--ry', x * 7 + 'deg'); el.style.setProperty('--rx', y * -7 + 'deg');
      };
      el.onpointerleave = () => { el.style.removeProperty('--rx'); el.style.removeProperty('--ry'); };
    });
    $$('.group .feats li, .news2 li').forEach(el => {
      el.onpointermove = e => {
        const r = el.getBoundingClientRect();
        el.style.setProperty('--mx', e.clientX - r.left + 'px'); el.style.setProperty('--my', e.clientY - r.top + 'px');
      };
    });
  }

  // Copy buttons
  $$('.copy').forEach(b => {
    if (!navigator.clipboard) return;
    b.hidden = false;
    b.onclick = async () => {
      const say = $('[role=status]', b);
      try { await navigator.clipboard.writeText(document.getElementById(b.dataset.copy).textContent.trim()); } catch { return; }
      b.classList.add('ok'); say.textContent = 'Copied';
      setTimeout(() => { b.classList.remove('ok'); say.textContent = 'Copy'; }, 1800);
    };
  });

  // Things rise into place as they come into view
  const seen = new IntersectionObserver(list => list.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('seen'); seen.unobserve(e.target); }
  }), { rootMargin: '0px 0px -8% 0px' });
  $$('.band h2, .band > .wrap > .lead, .scards > li, .figures dl > div, .walk li, .news2 li, .shelf article, .steps > div, .quote, .posts article, .plan, .group .feats li, .appx > *, .facts > div, details, .flow, .call .wrap > div').forEach(el => {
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
    if (on) slide(t);
  });
  // The dark pill slides to the chosen role
  const slide = t => [['--l', t.offsetLeft], ['--t', t.offsetTop], ['--w', t.offsetWidth], ['--h', t.offsetHeight]].forEach(([k, v]) => t.parentElement.style.setProperty(k, v + 'px'));
  tabs.forEach((t, i) => {
    t.onclick = () => choose(t);
    t.onkeydown = e => {
      const step = { ArrowRight: 1, ArrowLeft: -1 }[e.key];
      if (!step) return;
      const next = tabs[(i + step + tabs.length) % tabs.length];
      choose(next); next.focus();
    };
  });
  if (tabs.length) {
    choose(tabs[0]);
    const again = () => slide(tabs.find(t => t.getAttribute('aria-selected') === 'true'));
    addEventListener('resize', again); document.fonts?.ready.then(again);
  }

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

  // Help: search the guides and filter by role
  const hs = $('#hs');
  if (hs) {
    const box = hs.closest('.sift'), who = $$('[data-who]', box), rows = $$('#guides li');
    box.hidden = false;
    const apply = () => {
      const words = hs.value.toLowerCase().split(/\s+/).filter(Boolean), role = who.find(b => b.getAttribute('aria-pressed') === 'true').dataset.who;
      let shown = 0;
      rows.forEach(r => {
        r.hidden = !(words.every(w => r.dataset.f.includes(w)) && (!role || r.dataset.who.split(' ').includes(role)));
        if (!r.hidden) { shown++; r.classList.add('seen'); }
      });
      $('#noguide').hidden = shown > 0;
    };
    hs.oninput = apply;
    who.forEach(b => { b.onclick = () => { who.forEach(o => o.setAttribute('aria-pressed', o === b)); apply(); }; });
  }

  // Features: search, filter by role, and mark the section being read
  const sift = $('.sift:not(.helpsift)');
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
    who.forEach(b => { b.onclick = () => {
      const change = () => { who.forEach(o => o.setAttribute('aria-pressed', o === b)); apply(); };
      document.startViewTransition && !calm ? document.startViewTransition(change) : change();
    }; });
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
