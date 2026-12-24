import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

// The Cord form system.
// 1. Every form that posts to the contact / leads / careers routes gets friendly
//    bilingual validation, a sending state and server-error wiring (progressive
//    enhancement: without JS the forms post exactly as before).
// 2. Pages with [data-cf-page] (Contact, Careers) also get "the letter": a step
//    index, progress orb, chips, live signature, counter, file drop and motion.

const COPY = {
  en: {
    required: 'Please fill in this field.',
    name: 'Please tell us your name.',
    email: 'We need your email to reply.',
    emailBad: 'That email looks incomplete, e.g. name@company.com',
    phone: 'Add a number we can call you on.',
    phoneBad: 'Use digits only, with an optional + country code.',
    phoneLen: 'A phone number has 6 to 15 digits, including the country code.',
    select: 'Please choose an option.',
    tooLong: (n) => `Please keep it under ${n} characters.`,
    fileType: 'PDF or Word files only, please.',
    fileSize: 'The file must be under 5 MB.',
    generic: 'Please check this field.',
    summary: (n) => (n === 1 ? '1 field needs your attention.' : `${n} fields need your attention.`),
    sending: 'Sending…',
    toasts: {
      'تم إرسال الرسالة بنجاح': 'Message sent successfully.',
      'لم نتمكن من التعامل مع طلبك ، يرجى المحاولة مرة أخرى في وقت لاحق': 'We couldn’t process your request. Please try again later.',
    },
  },
  ar: {
    required: 'من فضلك املأ هذا الحقل.',
    name: 'من فضلك اكتب اسمك.',
    email: 'نحتاج بريدك الإلكتروني للرد عليك.',
    emailBad: 'يبدو أن البريد الإلكتروني غير مكتمل، مثال: name@company.com',
    phone: 'أضف رقمًا يمكننا الاتصال بك عليه.',
    phoneBad: 'استخدم الأرقام فقط، مع رمز الدولة (+) إن أردت.',
    phoneLen: 'رقم الهاتف من 6 إلى 15 رقمًا، شاملًا رمز الدولة.',
    select: 'من فضلك اختر أحد الخيارات.',
    tooLong: (n) => `الحد الأقصى ${n} حرفًا.`,
    fileType: 'ملفات PDF أو Word فقط من فضلك.',
    fileSize: 'يجب ألا يتجاوز حجم الملف 5 ميجابايت.',
    generic: 'من فضلك راجع هذا الحقل.',
    summary: () => 'من فضلك راجع الحقول المحددة.',
    sending: 'جارٍ الإرسال…',
    toasts: {},
  },
};

const ROUTE = /\/(contact-us|leads|careers)\/?$/i;
const EMAIL = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
const DB_LIMITS = { name: 50, email: 150, phone: 25, subject: 191, position: 255 };
const EASTERN_DIGITS = /[٠-٩۰-۹]/g;
const HAS_EASTERN = /[٠-٩۰-۹]/;

let live = null;
function announce(text) {
  if (!live) {
    live = document.createElement('div');
    live.className = 'sr-only';
    live.setAttribute('aria-live', 'polite');
    document.body.appendChild(live);
  }
  live.textContent = '';
  requestAnimationFrame(() => { live.textContent = text; });
}

const toLatinDigits = (value) => value.replace(EASTERN_DIGITS, (d) => String(d.charCodeAt(0) & 15));
const isPhone = (el) => el.type === 'tel' || el.name === 'phone';
const lenis = () => window.cordLenis;

function scrollToEl(el, offset = -140, immediate = false) {
  const instance = lenis();
  // force: Lenis can still be stopped while the first-visit loader exits.
  if (instance) instance.scrollTo(el, { offset, duration: 1.1, immediate, force: true });
  else el.scrollIntoView({ behavior: immediate ? 'auto' : 'smooth', block: 'center' });
}

/** Run once the first-visit loader has lifted (or right away on later pages). */
function whenReady(fn) {
  const loader = document.getElementById('cordLoader');
  if (!loader || loader.classList.contains('is-done') || document.documentElement.classList.contains('cord-seen')) {
    requestAnimationFrame(() => fn());
    return;
  }
  let fired = false;
  const go = () => { if (!fired) { fired = true; fn(); } };
  window.addEventListener('cord:loaded', go, { once: true });
  setTimeout(go, 4200);
}

/* ------------------------------------------------------------ validation */
function fieldsOf(form) {
  return [...form.elements].filter((el) => el.name && !el.disabled
    && !['hidden', 'submit', 'button', 'reset', 'image'].includes(el.type)
    && el.tagName !== 'BUTTON' && el.tagName !== 'FIELDSET' && el.tagName !== 'OBJECT');
}

function messageFor(el, t) {
  const value = el.type === 'file' ? '' : (el.value || '').trim();
  if (el.type === 'file') {
    const file = el.files && el.files[0];
    if (!file) return el.required ? t.required : '';
    const accept = (el.getAttribute('accept') || '').split(',').map((s) => s.trim().toLowerCase()).filter(Boolean);
    const ext = `.${file.name.split('.').pop().toLowerCase()}`;
    if (accept.length && !accept.includes(ext)) return t.fileType;
    const maxKb = Number(el.dataset.cfMaxkb || 0);
    if (maxKb && file.size > maxKb * 1024) return t.fileSize;
    return '';
  }
  if (el.type === 'radio') {
    if (!el.required) return '';
    return el.form && [...el.form.elements].some((r) => r.name === el.name && r.checked) ? '' : t.select;
  }
  if (el.tagName === 'SELECT') return el.required && !value ? t.select : '';
  if (!value) {
    if (!el.required) return '';
    if (el.type === 'email' || el.name === 'email') return t.email;
    if (isPhone(el)) return t.phone;
    if (el.name === 'name') return t.name;
    return t.required;
  }
  if ((el.type === 'email' || el.name === 'email') && !EMAIL.test(value)) return t.emailBad;
  if (isPhone(el)) {
    const digits = toLatinDigits(value).replace(/[\s().-]/g, '');
    // Wrong characters and wrong length get different hints ("12" is digits, just too short).
    if (!/^\+?\d+$/.test(digits)) return t.phoneBad;
    if (!/^\+?\d{6,15}$/.test(digits)) return t.phoneLen;
  }
  if (el.maxLength > 0 && value.length > el.maxLength) return t.tooLong(el.maxLength);
  if (el.validity && !el.validity.valid && !el.validity.valueMissing) return t.generic;
  return '';
}

/** Where a field's message lives: the page's own slot, a legacy help-block, or a new one. */
function messageSlot(el, form) {
  if (el._cfMsg) return el._cfMsg;
  const cfField = el.closest('.cf-field');
  let slot = cfField ? cfField.querySelector('.cf-field__msg') : null;
  if (!slot) {
    const group = el.closest('.form-group, .input-box, label, .pd-form__field');
    const legacy = group && group !== form ? group.querySelector('.help-block.with-errors') : null;
    slot = legacy || document.createElement('small');
    slot.classList.add('cf-msg');
    if (!legacy) {
      if (form.classList.contains('cf-compact')) form.appendChild(slot);
      else if (el.parentElement.tagName === 'LABEL') el.parentElement.appendChild(slot);
      else el.insertAdjacentElement('afterend', slot);
    }
  }
  if (!slot.id) slot.id = `cf-msg-${Math.random().toString(36).slice(2, 8)}`;
  const describedBy = (el.getAttribute('aria-describedby') || '').split(/\s+/).filter(Boolean);
  if (!describedBy.includes(slot.id)) el.setAttribute('aria-describedby', [...describedBy, slot.id].join(' '));
  el._cfMsg = slot;
  return slot;
}

function paint(el, form, msg, { touched }) {
  const group = el.closest('.cf-field');
  const slot = messageSlot(el, form);
  const hasValue = el.type === 'file' ? !!(el.files && el.files.length)
    : el.type === 'radio' ? [...form.elements].some((r) => r.name === el.name && r.checked)
      : !!(el.value || '').trim();
  if (msg) {
    el.setAttribute('aria-invalid', 'true');
    if (slot.textContent !== msg) slot.textContent = msg;
    slot.hidden = false;
  } else {
    el.removeAttribute('aria-invalid');
    slot.textContent = '';
  }
  el.classList.toggle('is-cf-valid', !msg && hasValue && touched);
  if (group) {
    group.classList.toggle('is-invalid', !!msg);
    group.classList.toggle('is-valid', !msg && hasValue);
  }
}

/* ------------------------------------------------------------ enhance */
function enhance(form, t) {
  if (form.dataset.cfReady) return;
  form.dataset.cfReady = '1';
  form.classList.add('cf-enhanced');
  form.noValidate = true;

  const toContact = /contact-us\/?$/i.test(form.getAttribute('action') || '');
  const fields = fieldsOf(form);
  fields.forEach((el) => {
    // The contact table needs a name and a phone (NOT NULL columns): ask for
    // them up front instead of failing after the round trip.
    if (toContact && ['name', 'email', 'phone'].includes(el.name) && el.tagName === 'INPUT') el.required = true;
    if (DB_LIMITS[el.name] && el.tagName === 'INPUT' && el.type !== 'radio' && !(el.maxLength > 0)) el.maxLength = DB_LIMITS[el.name];
    if (el.type === 'email') { el.setAttribute('dir', 'ltr'); el.setAttribute('inputmode', 'email'); }
    if (isPhone(el)) { el.setAttribute('dir', 'ltr'); el.setAttribute('inputmode', 'tel'); }
    // A placeholder <option> without a value submits its label: make it empty.
    if (el.tagName === 'SELECT') {
      const first = el.options[0];
      if (first && !first.hasAttribute('value') && el.required) first.value = '';
    }
  });
  const visible = fields.filter((el) => el.type !== 'radio' && el.type !== 'file');
  if (visible.length === 1) form.classList.add('cf-compact');

  // Server-side errors already in the markup mark their fields.
  fields.forEach((el) => {
    const group = el.closest('.cf-field');
    if (group && group.classList.contains('is-invalid')) el.setAttribute('aria-invalid', 'true');
  });

  const touched = new WeakSet();
  const check = (el, force) => {
    if (force) touched.add(el);
    const msg = messageFor(el, t);
    if (touched.has(el) || el.getAttribute('aria-invalid') === 'true') paint(el, form, msg, { touched: touched.has(el) });
    return !msg;
  };

  form.addEventListener('focusout', (event) => {
    const el = event.target;
    if (!fields.includes(el)) return;
    if (isPhone(el) && HAS_EASTERN.test(el.value)) el.value = toLatinDigits(el.value);
    if ((el.value || '').trim() || el.required) check(el, true);
  });
  const onEdit = (event) => {
    const el = event.target;
    if (!fields.includes(el)) return;
    if (el.type === 'radio' || el.type === 'file' || el.tagName === 'SELECT') touched.add(el);
    check(el, false);
    form.dispatchEvent(new CustomEvent('cf:change'));
  };
  form.addEventListener('input', onEdit);
  form.addEventListener('change', onEdit);

  const submits = [...form.querySelectorAll('button[type="submit"], button:not([type]), input[type="submit"]')];
  form.addEventListener('submit', (event) => {
    if (form.classList.contains('is-sending')) { event.preventDefault(); return; }
    const invalid = fields.filter((el) => !check(el, true));
    if (invalid.length) {
      event.preventDefault();
      const first = invalid[0];
      const box = first.closest('.cf-field') || first;
      box.classList.remove('cf-shake');
      void box.offsetWidth;
      box.classList.add('cf-shake');
      box.addEventListener('animationend', () => box.classList.remove('cf-shake'), { once: true });
      first.focus({ preventScroll: true });
      scrollToEl(first);
      announce(t.summary(new Set(invalid.map((el) => el.name)).size));
      form.dispatchEvent(new CustomEvent('cf:change'));
      return;
    }
    fields.forEach((el) => { if (isPhone(el)) el.value = toLatinDigits(el.value).trim(); });
    // Show the sending state only when nothing else cancelled the submit.
    setTimeout(() => {
      if (event.defaultPrevented) return;
      form.classList.add('is-sending');
      form.setAttribute('aria-busy', 'true');
      const button = event.submitter || submits[0];
      if (button && !form.classList.contains('cf-form')) {
        button.classList.add('cf-busy');
        button.setAttribute('aria-disabled', 'true');
        if (!button.querySelector('.cf-spin')) button.insertAdjacentHTML('beforeend', '<span class="cf-spin" aria-hidden="true"></span>');
      }
      announce(t.sending);
    });
  });

  // Coming back through the back/forward cache: the page must be usable again.
  window.addEventListener('pageshow', (event) => {
    if (!event.persisted) return;
    form.classList.remove('is-sending');
    form.removeAttribute('aria-busy');
    submits.forEach((b) => { b.classList.remove('cf-busy'); b.removeAttribute('aria-disabled'); b.querySelector('.cf-spin')?.remove(); });
  });

  return { form, fields, check };
}

/* ------------------------------------------------------------ the letter */
function letter(page, api, ctx) {
  const { form, fields, check } = api;
  const { reduced, rtl, finePointer } = ctx;
  const stage = page.querySelector('[data-cf-letter]');
  const index = page.querySelector('[data-cf-index]');
  const steps = [...form.querySelectorAll('[data-cf-field]')];
  const byKey = (key) => steps.find((s) => s.dataset.cfField === key);
  const inputOf = (step) => step && step.querySelector('input:not([type="hidden"]), textarea, select');

  // Step state: done when it holds a valid value; the orb ring shows progress.
  const isDone = (step) => {
    const els = fields.filter((el) => step.contains(el));
    if (!els.length) return false;
    const filled = els.some((el) => (el.type === 'file' ? el.files && el.files.length : el.type === 'radio' ? el.checked : (el.value || '').trim()));
    return filled && els.every((el) => !messageFor(el, COPY[rtl ? 'ar' : 'en']));
  };
  const required = fields.filter((el) => el.required);
  const sync = () => {
    let done = 0;
    const states = steps.map((step) => { const d = isDone(step); if (d) done += 1; return [step, d]; });
    form.style.setProperty('--cf-progress', (done / steps.length).toFixed(3));
    form.classList.toggle('is-ready', required.every((el) => !messageFor(el, COPY[rtl ? 'ar' : 'en'])));
    if (index) {
      states.forEach(([step, d]) => {
        const li = index.querySelector(`[data-cf-step="${step.dataset.cfField}"]`);
        if (!li) return;
        li.classList.toggle('is-done', d);
        li.classList.toggle('is-error', step.classList.contains('is-invalid'));
      });
    }
  };
  form.addEventListener('cf:change', sync);
  sync();

  if (index) {
    form.addEventListener('focusin', (event) => {
      const step = event.target.closest('[data-cf-field]');
      index.querySelectorAll('li').forEach((li) => li.classList.toggle('is-active', !!step && li.dataset.cfStep === step.dataset.cfField));
    });
    form.addEventListener('focusout', () => {
      setTimeout(() => { if (!form.contains(document.activeElement)) index.querySelectorAll('li.is-active').forEach((li) => li.classList.remove('is-active')); });
    });
    index.addEventListener('click', (event) => {
      const li = event.target.closest('li[data-cf-step]');
      const el = li && inputOf(byKey(li.dataset.cfStep));
      if (!el || form.hidden) return;
      el.focus({ preventScroll: true });
      scrollToEl(el, -200);
    });
  }

  // Live signature
  const name = form.querySelector('[name="name"]');
  const signature = form.querySelector('[data-cf-signature]');
  if (name && signature) {
    const sign = () => { signature.textContent = name.value.trim().slice(0, 50); };
    name.addEventListener('input', sign);
    sign();
  }

  // Country-code chips
  const phone = form.querySelector('[name="phone"]');
  const dials = [...form.querySelectorAll('[data-cf-dial]')];
  if (phone && dials.length) {
    // The pressed chip is the longest code the number starts with.
    const syncDial = () => {
      const v = phone.value.replace(/\s+/g, '');
      const match = dials.map((c) => c.dataset.cfDial).filter((code) => v.startsWith(code)).sort((a, b) => b.length - a.length)[0];
      dials.forEach((chip) => chip.setAttribute('aria-pressed', String(chip.dataset.cfDial === match)));
    };
    dials.forEach((chip) => chip.addEventListener('click', () => {
      // Swap any existing code and drop the local trunk 0 (010… → +20 10…).
      const rest = toLatinDigits(phone.value.trim()).replace(/^\+\d{1,4}\s*/, '').replace(/^0(?=\d)/, '');
      phone.value = rest ? `${chip.dataset.cfDial} ${rest}` : `${chip.dataset.cfDial} `;
      phone.focus();
      const end = phone.value.length;
      try { phone.setSelectionRange(end, end); } catch { /* tel inputs support it */ }
      phone.dispatchEvent(new Event('input', { bubbles: true }));
    }));
    phone.addEventListener('input', syncDial);
    syncDial();
  }

  // Subject quick picks
  const subject = form.querySelector('input[name="subject"]:not([type="radio"])');
  const pickBox = form.querySelector('[data-cf-picks]');
  const source = document.querySelector('.ask-form select[name="subject"]');
  if (pickBox && source && !pickBox.children.length) {
    const names = [...new Set([...source.options].map((o) => o.value.trim()).filter(Boolean))];
    names.forEach((value) => {
      const chip = document.createElement('button');
      chip.type = 'button';
      chip.className = 'cf-chip';
      chip.dataset.cfPick = value;
      chip.setAttribute('aria-pressed', 'false');
      chip.textContent = value;
      pickBox.appendChild(chip);
    });
    pickBox.hidden = !names.length;
  }
  const picks = [...form.querySelectorAll('[data-cf-pick]')];
  if (subject && picks.length) {
    const syncPicks = () => picks.forEach((chip) => chip.setAttribute('aria-pressed', String(subject.value.trim() === chip.dataset.cfPick)));
    picks.forEach((chip) => chip.addEventListener('click', () => {
      const on = chip.getAttribute('aria-pressed') === 'true';
      subject.value = on ? '' : chip.dataset.cfPick;
      subject.dispatchEvent(new Event('input', { bubbles: true }));
      if (!on && !reduced) gsap.fromTo(chip, { scale: 0.9 }, { scale: 1, duration: 0.5, ease: 'back.out(3)', clearProps: 'scale' });
    }));
    subject.addEventListener('input', syncPicks);
    syncPicks();
  }

  // Message counter + auto-grow
  form.querySelectorAll('textarea').forEach((area) => {
    const counter = area.closest('.cf-field')?.querySelector('[data-cf-count]');
    const num = counter?.querySelector('b');
    const max = area.maxLength > 0 ? area.maxLength : 0;
    const grow = () => {
      area.style.setProperty('--cf-h', 'auto');
      const h = area.scrollHeight;
      area.style.setProperty('--cf-h', `${h + 2}px`);
    };
    const count = () => {
      const n = area.value.length;
      if (num) num.textContent = String(n);
      if (counter && max) {
        counter.classList.toggle('is-near', n >= max * 0.9 && n < max);
        counter.classList.toggle('is-full', n >= max);
      }
    };
    area.addEventListener('input', () => { count(); grow(); });
    count();
    if (area.value) grow();
  });

  // Resume drop zone
  const drop = form.querySelector('[data-cf-drop]');
  if (drop) {
    const input = drop.querySelector('input[type="file"]');
    const label = drop.querySelector('[data-cf-drop-name]');
    const clear = form.querySelector('[data-cf-drop-clear]');
    const show = () => {
      const file = input.files && input.files[0];
      drop.classList.toggle('is-filled', !!file && !messageFor(input, COPY[rtl ? 'ar' : 'en']));
      label.textContent = file ? `${file.name} · ${(file.size / 1048576).toFixed(file.size < 1048576 ? 2 : 1)} MB` : label.dataset.empty;
      if (clear) clear.hidden = !file;
    };
    input.addEventListener('change', show);
    ['dragenter', 'dragover'].forEach((type) => drop.addEventListener(type, () => drop.classList.add('is-over')));
    ['dragleave', 'drop'].forEach((type) => drop.addEventListener(type, () => drop.classList.remove('is-over')));
    clear?.addEventListener('click', () => {
      input.value = '';
      input.dispatchEvent(new Event('change', { bubbles: true }));
      input.focus();
    });
    show();
  }

  // "Write another" after a sent message reopens the form in place.
  const sent = page.querySelector('[data-cf-sent]');
  page.querySelector('[data-cf-again]')?.addEventListener('click', (event) => {
    event.preventDefault();
    sent.hidden = true;
    form.hidden = false;
    ScrollTrigger.refresh();
    inputOf(byKey('name'))?.focus({ preventScroll: true });
  });

  // Land on the outcome after the round trip: the sent seal or the first error.
  const firstServerError = steps.find((s) => s.classList.contains('is-invalid'));
  const summary = form.querySelector('.cf-alert');
  if (sent || firstServerError || summary) {
    whenReady(() => {
      const sheet = page.querySelector('[data-cf-sheet]');
      const target = firstServerError ? inputOf(firstServerError) : (sheet || sent || summary);
      scrollToEl(target, firstServerError ? -220 : -110, reduced);
      setTimeout(() => {
        const focusEl = sent || (firstServerError && inputOf(firstServerError));
        if (focusEl) focusEl.focus({ preventScroll: true });
        // Fallback if the smooth scroll was cancelled (e.g. by a touch).
        const rect = target.getBoundingClientRect();
        if (rect.bottom < 0 || rect.top > window.innerHeight) scrollToEl(target, -110, true);
      }, reduced ? 50 : 1200);
      // Server messages stay as written until the visitor edits that field.
    });
  }

  if (!stage) return;

  // Pointer glow on the stage and a magnetic send orb (fine pointers only).
  if (finePointer && !reduced) {
    const glow = stage.querySelector('.cf-letter__glow');
    if (glow) {
      const xTo = gsap.quickTo(glow, 'x', { duration: 1.1, ease: 'power3' });
      const yTo = gsap.quickTo(glow, 'y', { duration: 1.1, ease: 'power3' });
      stage.addEventListener('pointermove', (event) => {
        const rect = stage.getBoundingClientRect();
        xTo(event.clientX - rect.left);
        yTo(event.clientY - rect.top);
      }, { passive: true });
    }
    const send = form.querySelector('[data-cf-send]');
    const zone = send?.closest('.cf-sign');
    if (send && zone) {
      const sx = gsap.quickTo(send, 'x', { duration: 0.45, ease: 'power3' });
      const sy = gsap.quickTo(send, 'y', { duration: 0.45, ease: 'power3' });
      zone.addEventListener('pointermove', (event) => {
        const rect = send.getBoundingClientRect();
        const dx = event.clientX - (rect.left + rect.width / 2);
        const dy = event.clientY - (rect.top + rect.height / 2);
        if (Math.hypot(dx, dy) > rect.width * 1.4) { sx(0); sy(0); return; }
        sx(dx * 0.28);
        sy(dy * 0.28);
      }, { passive: true });
      zone.addEventListener('pointerleave', () => gsap.to(send, { x: 0, y: 0, duration: 0.8, ease: 'elastic.out(1, 0.45)', overwrite: true }));
    }
  }

  if (reduced) return;

  // Scroll-lit title: words light up as the stage rises into view.
  const title = stage.querySelector('[data-cf-lit]');
  if (title && !title.dataset.cfSplit) {
    title.dataset.cfSplit = '1';
    const words = title.textContent.trim().split(/\s+/);
    title.setAttribute('aria-label', title.textContent.trim());
    title.innerHTML = words.map((w) => `<span class="cf-litw" aria-hidden="true">${w.replace(/[&<>"]/g, (c) => `&#${c.charCodeAt(0)};`)}</span>`).join(' ');
    const spans = [...title.querySelectorAll('.cf-litw')];
    const light = (p) => spans.forEach((s, i) => s.style.setProperty('--cf-lit', Math.min(1, Math.max(0.16, p * (spans.length + 1) - i)).toFixed(3)));
    light(0);
    ScrollTrigger.create({
      trigger: stage, start: 'top 85%', end: 'top 25%',
      onUpdate: (self) => light(self.progress),
      onRefresh: (self) => light(self.progress),
    });
  }

  // Entrance: the sheet slides up and settles like a letter on a desk.
  const sheet = stage.querySelector('[data-cf-sheet]');
  if (sheet) {
    gsap.fromTo(sheet, { y: 90, rotation: rtl ? 2.5 : -2.5, transformOrigin: rtl ? '0% 100%' : '100% 100%' }, {
      y: 0, rotation: 0, duration: 1.3, ease: 'expo.out', clearProps: 'transform',
      scrollTrigger: { trigger: stage, start: 'top 82%', once: true },
    });
    const stamp = sheet.querySelector('[data-cf-stamp]');
    if (stamp && !sent) {
      gsap.fromTo(stamp, { rotation: rtl ? 30 : -30 }, {
        rotation: rtl ? -30 : 30, ease: 'none',
        scrollTrigger: { trigger: stage, start: 'top bottom', end: 'bottom top', scrub: 0.6 },
      });
    }
  }
}

/* ------------------------------------------------------------ bento */
function bento(page, { finePointer, reduced }) {
  const grid = page.querySelector('[data-cf-bento]');
  if (!grid) return;
  if (finePointer) {
    grid.addEventListener('pointermove', (event) => {
      const card = event.target.closest('.cf-card');
      if (!card) return;
      const rect = card.getBoundingClientRect();
      card.style.setProperty('--mx', `${event.clientX - rect.left}px`);
      card.style.setProperty('--my', `${event.clientY - rect.top}px`);
    }, { passive: true });
  }
  if (reduced) return;
  const cards = grid.querySelectorAll('.cf-card');
  gsap.fromTo(cards, { y: 60, rotationX: -12, transformPerspective: 900, transformOrigin: '50% 0%' }, {
    y: 0, rotationX: 0, duration: 1.1, ease: 'expo.out', stagger: 0.07, clearProps: 'transform',
    scrollTrigger: { trigger: grid, start: 'top 85%', once: true },
  });
}

/* ------------------------------------------------------------ hero */
function hero(page, { reduced }) {
  const jump = page.querySelector('.cf-hero__jump');
  if (!jump) return;
  jump.querySelector('a[href="#cf-letter"]')?.addEventListener('click', (event) => {
    const target = document.getElementById('cf-letter');
    if (!target) return;
    event.preventDefault();
    scrollToEl(target, -80);
    setTimeout(() => target.querySelector('.cf-form:not([hidden]) .cf-field__input')?.focus({ preventScroll: true }), reduced ? 0 : 900);
  });
  if (reduced) return;
  const items = [...page.querySelectorAll('.cf-hero__lead, .cf-hero__jump > *')];
  if (!items.length) return;
  // Held by a class (not inline opacity) until the loader lifts, then risen in.
  items.forEach((el) => el.classList.add('cf-hold'));
  whenReady(() => {
    items.forEach((el) => el.classList.remove('cf-hold'));
    gsap.fromTo(items, { autoAlpha: 0, y: 26 }, {
      autoAlpha: 1, y: 0, duration: 1, ease: 'expo.out', stagger: 0.08, delay: 0.35, clearProps: 'transform,opacity,visibility',
    });
  });
}

/* ------------------------------------------------------------ flash toasts */
function localizeToasts(rtl) {
  if (rtl) return;
  const map = COPY.en.toasts;
  document.querySelectorAll('#toast-container .toast-message').forEach((node) => {
    const text = node.textContent.trim();
    if (map[text]) node.textContent = map[text];
  });
}

export function initCordForms({ reduced = false, rtl = false, finePointer = false, isMobile = false } = {}) {
  const t = COPY[rtl ? 'ar' : 'en'];
  localizeToasts(rtl);

  const forms = [...document.querySelectorAll('form')].filter((form) => {
    if (form.matches('[role="search"], [data-cf-skip]')) return false;
    if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') return false;
    try { return ROUTE.test(new URL(form.getAttribute('action') || '', window.location.href).pathname); } catch { return false; }
  });
  if (!forms.length) return;
  const apis = forms.map((form) => enhance(form, t)).filter(Boolean);

  const page = document.querySelector('[data-cf-page]');
  if (!page) return;
  const ctx = { reduced, rtl, finePointer, isMobile };
  const main = apis.find((api) => api.form.matches('[data-cf-steps]') && page.contains(api.form));
  if (main) letter(page, main, ctx);
  bento(page, ctx);
  hero(page, ctx);
}
