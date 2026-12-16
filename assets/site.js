/* Lenity Management Services — shared site script (no dependencies) */
(() => {
  'use strict';
  const EMAIL = 'laura@lenitymanagement.com';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => [...r.querySelectorAll(s)];

  /* ---------- Page loader: hold at least ~1.1s so the mark can draw, then fade ---------- */
  const root = document.documentElement, loader = $('#loader');
  if (loader && root.classList.contains('is-loading')) {
    const reduced = matchMedia('(prefers-reduced-motion: reduce)').matches;
    const minShow = reduced ? 300 : 1100, t0 = performance.now();
    const hide = () => {
      setTimeout(() => {
        loader.classList.add('out'); root.classList.remove('is-loading');
        try { sessionStorage.setItem('lenity-seen', '1'); } catch (_) {}
      }, Math.max(0, minShow - (performance.now() - t0)));
    };
    if (document.readyState === 'complete') hide(); else addEventListener('load', hide, { once: true });
  }

  /* ---------- Footer year ---------- */
  $$('[data-year]').forEach(el => { el.textContent = new Date().getFullYear(); });

  /* ---------- Mobile menu (modal dialog with focus trap) ---------- */
  const burger = $('#burger'), mm = $('#mm'), mmClose = $('#mmClose');
  if (burger && mm && mmClose) {
    const open = () => { mm.classList.add('open'); mm.removeAttribute('aria-hidden'); document.body.classList.add('lock'); burger.setAttribute('aria-expanded', 'true'); setTimeout(() => mmClose.focus(), 40); };
    const close = (refocus) => { if (!mm.classList.contains('open')) return; mm.classList.remove('open'); mm.setAttribute('aria-hidden', 'true'); document.body.classList.remove('lock'); burger.setAttribute('aria-expanded', 'false'); if (refocus) burger.focus(); };
    burger.addEventListener('click', open);
    mmClose.addEventListener('click', () => close(true));
    mm.addEventListener('keydown', e => {
      if (e.key === 'Escape') close(true);
      if (e.key !== 'Tab') return;
      const f = $$('a,button', mm), first = f[0], last = f[f.length - 1];
      if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
      else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
    });
    addEventListener('resize', () => { if (innerWidth > 1220) close(false); });
  }

  /* ---------- Home: division preview follows hover / keyboard focus ---------- */
  const dossier = $('[data-dossier]');
  if (dossier) {
    const pv = { img: $('#pvImg'), label: $('#pvLabel'), title: $('#pvTitle'), lead: $('#pvLead'), who: $('#pvWho'), link: $('#pvLink') };
    const rows = $$('a[data-pv]', dossier);
    const show = a => {
      if (a.classList.contains('is-active')) return;
      rows.forEach(r => r.classList.toggle('is-active', r === a));
      const d = a.dataset;
      pv.img.style.opacity = '0';
      setTimeout(() => { pv.img.src = d.img; pv.img.alt = d.alt; pv.img.style.opacity = '1'; }, 120);
      pv.label.textContent = d.label; pv.title.textContent = d.title; pv.lead.textContent = d.lead; pv.who.textContent = d.who;
      pv.link.href = a.getAttribute('href'); pv.link.firstChild.textContent = 'Explore ' + d.short + ' ';
    };
    rows.forEach(a => { a.addEventListener('mouseenter', () => show(a)); a.addEventListener('focus', () => show(a)); });
  }

  /* ---------- Shared validation helpers ---------- */
  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  const markBad = el => { el.closest('.fld').classList.add('bad'); el.setAttribute('aria-invalid', 'true'); };
  const clearBad = el => { const f = el.closest('.fld'); if (f) f.classList.remove('bad'); el.removeAttribute('aria-invalid'); };

  /* ---------- Contact form ---------- */
  const form = $('#inquiry');
  if (form) {
    const TYPES = {
      proposal:   { label: 'Request a Proposal', d: 'Share your objectives and we will prepare a tailored proposal.', b: 'Prepare Proposal Request', extra: true, msg: true, ml: 'Your objectives' },
      rfp:        { label: 'Submit an RFP', d: 'Send details of your procurement opportunity. You can attach RFP documents when you send the email.', b: 'Prepare RFP Submission', extra: true, msg: true, ml: 'RFP summary and requirements' },
      consult:    { label: 'Schedule a Consultation', d: 'Tell us about your organization and suggest a few times that suit you, with your time zone.', b: 'Prepare Consultation Request', extra: false, msg: true, ml: 'What you would like to discuss, and times that suit you' },
      bid:        { label: 'Conference Bidding Support', d: 'Planning to bid to host your congress or annual meeting? Tell us about the event.', b: 'Prepare Bidding Inquiry', extra: true, msg: true, ml: 'The event, expected attendance and host-city ambitions' },
      partner:    { label: 'Become a Strategic Partner', d: 'Tell us about your organization and the partnership you have in mind.', b: 'Prepare Partnership Inquiry', extra: false, msg: true, ml: 'The partnership you have in mind' },
      profile:    { label: 'Request Company Profile', d: 'We will send our company profile to support your vendor evaluation.', b: 'Prepare Profile Request', extra: false, msg: false, ml: 'Anything we should know' },
      capability: { label: 'Request Capability Statement', d: 'Our capability statement introduces Lenity and its proposed international delivery partnership.', b: 'Prepare Capability Request', extra: false, msg: false, ml: 'Anything we should know' }
    };
    const types = $('#types'), done = $('#done'), alertBox = $('#fmAlert');
    const f = { name: $('#fName'), org: $('#fOrg'), email: $('#fEmail'), svc: $('#fSvc'), date: $('#fDate'), msg: $('#fMsg'), hp: $('#fWeb') };
    let cur = 'proposal';
    types.innerHTML = Object.entries(TYPES).map(([k, t]) => `<button type="button" data-k="${k}" aria-pressed="false" aria-controls="inquiry">${t.label}</button>`).join('');

    const clearAll = () => { $$('.fld.bad', form).forEach(x => x.classList.remove('bad')); $$('[aria-invalid]', form).forEach(x => x.removeAttribute('aria-invalid')); alertBox.hidden = true; };
    function setType(k, service, fromUser) {
      if (!TYPES[k]) k = 'proposal';
      cur = k; const t = TYPES[k];
      $('#fTitle').textContent = t.label; $('#fDesc').textContent = t.d; $('#fBtn').textContent = t.b;
      $('#dWrap').hidden = $('#bWrap').hidden = !t.extra;
      $('#fMsgLbl').textContent = t.ml; $('#fMsgOpt').textContent = t.msg ? '' : 'optional';
      f.msg.required = t.msg;
      $$('button', types).forEach(b => b.setAttribute('aria-pressed', String(b.dataset.k === k)));
      if (service) { const ok = [...f.svc.options].some(o => o.value === service); f.svc.value = ok ? service : ''; }
      clearAll(); done.hidden = true; form.hidden = false;
      if (fromUser) { const u = new URL(location.href); u.searchParams.set('type', k); history.replaceState(null, '', u); }
    }
    const q = new URLSearchParams(location.search);
    setType(q.get('type') || 'proposal', q.get('service') || '');
    types.addEventListener('click', e => { const b = e.target.closest('button[data-k]'); if (b) setType(b.dataset.k, null, true); });
    form.addEventListener('input', e => { if (e.target.matches('input,textarea,select')) clearBad(e.target); });

    function validate() {
      clearAll(); const bad = [];
      const chk = (el, ok) => { if (!ok) { markBad(el); bad.push(el); } };
      chk(f.name, f.name.value.trim().length > 1);
      chk(f.org, f.org.value.trim().length > 1);
      chk(f.email, EMAIL_RE.test(f.email.value.trim()));
      if (!$('#dWrap').hidden && f.date.value) { const today = new Date(); today.setHours(0, 0, 0, 0); chk(f.date, new Date(f.date.value + 'T00:00:00') >= today); }
      if (TYPES[cur].msg) chk(f.msg, f.msg.value.trim().length >= 20);
      return bad;
    }
    form.addEventListener('submit', e => {
      e.preventDefault();
      if (f.hp.value) return; // honeypot: ignore automated submissions
      const bad = validate();
      if (bad.length) {
        alertBox.textContent = bad.length === 1 ? 'Please correct the highlighted field before continuing.' : `Please correct the ${bad.length} highlighted fields before continuing.`;
        alertBox.hidden = false; bad[0].focus(); return;
      }
      const data = new FormData(form); data.delete('website');
      if ($('#dWrap').hidden) { data.delete('Date'); data.delete('Budget'); }
      const t = TYPES[cur];
      let text = `${t.label}\n${'-'.repeat(t.label.length)}\n`;
      for (const [k, v] of data) { const val = String(v).trim(); if (val) text += k === 'Message' ? `\n${val}\n` : `${k}: ${val}\n`; }
      $('#doneTx').value = text;
      const subject = `${t.label} — ${String(data.get('Organization') || '').trim()}`;
      let body = text; if (body.length > 1800) body = body.slice(0, 1800) + '\n[…shortened — please paste the full text copied from the website]';
      $('#mailB').href = `mailto:${EMAIL}?subject=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
      $('#copyLive').textContent = '';
      form.hidden = true; done.hidden = false; done.focus({ preventScroll: true }); done.scrollIntoView({ block: 'start' });
    });
    $('#copyB').addEventListener('click', async () => {
      const tx = $('#doneTx');
      try { await navigator.clipboard.writeText(tx.value); $('#copyLive').textContent = `Copied. Paste it into an email to ${EMAIL}.`; }
      catch { tx.focus(); tx.select(); $('#copyLive').textContent = 'Text selected — press Ctrl+C (or ⌘C) to copy.'; }
    });
    $('#againB').addEventListener('click', () => { done.hidden = true; form.hidden = false; form.scrollIntoView({ block: 'start' }); f.name.focus({ preventScroll: true }); });
  }

  /* ---------- Newsletter (honest: no list backend yet) ---------- */
  const nl = $('#nlForm');
  if (nl) {
    const el = $('#nlE');
    el.addEventListener('input', () => clearBad(el));
    nl.addEventListener('submit', e => {
      e.preventDefault();
      if (!EMAIL_RE.test(el.value.trim())) { markBad(el); el.focus(); return; }
      const addr = el.value.trim();
      const href = `mailto:${EMAIL}?subject=${encodeURIComponent('Newsletter subscription')}&body=${encodeURIComponent('Please add ' + addr + ' to the Lenity newsletter.')}`;
      const wrap = $('#nlWrap');
      wrap.innerHTML = `<p tabindex="-1" id="nlDone" style="margin:0"><strong style="color:var(--ink);font-family:var(--hd)">Thanks.</strong> Our mailing list isn't automated yet, so please <a class="inline-link" href="${href}">send us a quick email</a> and we'll add you.</p>`;
      $('#nlDone').focus();
    });
  }
})();
