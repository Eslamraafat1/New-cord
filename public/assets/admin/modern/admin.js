(() => {
    const burger = document.getElementById('adm-burger');
    const toggle = (open) => {
        document.body.classList.toggle('side-open', open);
        burger.setAttribute('aria-expanded', String(open));
    };
    burger.addEventListener('click', (e) => {
        e.stopPropagation();
        toggle(!document.body.classList.contains('side-open'));
    });
    document.addEventListener('click', (e) => {
        if (document.body.classList.contains('side-open') && (!e.target.closest('.adm-side') || e.target.closest('.adm-side a'))) toggle(false);
    });
    document.addEventListener('keydown', (e) => e.key === 'Escape' && toggle(false));

    // The site-text screens are one page that switches on the address hash.
    const links = [...document.querySelectorAll('.adm-side [data-hash]')];
    const mark = () => {
        if (!document.getElementById('studio')) return;
        const now = links.find((a) => location.hash.startsWith(a.dataset.hash)) || links[0];
        links.forEach((a) => (a === now ? a.setAttribute('aria-current', 'page') : a.removeAttribute('aria-current')));
        document.querySelector('.adm-title').textContent = now.title;
    };
    // Keep the open screen when the language changes.
    document.querySelector('.adm-lang')?.addEventListener('click', (e) => (e.currentTarget.hash = location.hash));
    addEventListener('hashchange', mark);
    mark();
    // Bring the open section into view in the menu, without moving the page.
    const side = document.getElementById('adm-side');
    const here = side.querySelector('[aria-current]');
    if (here) side.scrollTop = here.offsetTop - side.clientHeight / 2;
})();

// The upload box writes its own English hint after it starts.
if (document.documentElement.lang === 'ar') $(window).on('load', () => {
    $('.dropify-message p').not('.dropify-error').text('اسحب الصورة هنا أو دوس علشان تختارها');
    $('.dropify-clear').text('شيل');
    $('.dropify-infos-message').text('اسحب صورة تانية أو دوس علشان تبدّلها');
});

if (document.documentElement.lang === 'ar') {
    const ask = window.confirm.bind(window);
    const arabic = {
        'Are you sure?': 'متأكد؟',
        'Delete ALL game sessions, attempts, and leads? This cannot be undone.': 'تمسح كل جلسات اللعبة والمحاولات والطلبات؟ مفيش رجوع بعدها.',
        'Delete this campaign and all its pieces?': 'تمسح الحملة دي وكل قطعها؟',
        'Delete this image?': 'تمسح الصورة دي؟',
        'Remove this piece?': 'تشيل القطعة دي؟',
    };
    window.confirm = (text) => ask(arabic[text] ?? text);
}

// Edit forms: a live Google preview and letter count under the meta fields.
['en', 'ar'].forEach((side) => {
    const title = document.querySelector(`form [name=meta_title_${side}]`);
    const text = document.querySelector(`form [name=meta_description_${side}], form [name=meta_desc_${side}]`);
    if (!title || !text) return;
    const arabic = document.documentElement.lang === 'ar';
    const box = document.createElement('div');
    box.className = 'google-box';
    box.dir = side === 'ar' ? 'rtl' : 'ltr';
    box.innerHTML = '<small></small><b></b><p></p>';
    text.after(box);
    const meter = (field, limit) => {
        const el = document.createElement('small');
        el.className = 'google-count';
        field.after(el);
        return () => {
            const size = field.value.trim().length;
            el.textContent = `${size} / ${limit}`;
            el.classList.toggle('over', size > limit);
        };
    };
    const counts = [meter(title, 60), meter(text, 160)];
    const draw = () => {
        counts.forEach((count) => count());
        box.children[0].textContent = arabic ? 'شكلها في جوجل' : 'How it looks on Google';
        box.children[1].textContent = title.value || '—';
        box.children[2].textContent = text.value || '—';
    };
    [title, text].forEach((field) => field.addEventListener('input', draw));
    draw();
});
