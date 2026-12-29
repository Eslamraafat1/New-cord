// Menu and design: sections, arranging lists, colour preview and the save bar.
(() => {
    const form = document.getElementById('parts');
    const all = (selector, root = form) => [...root.querySelectorAll(selector)];
    const one = (selector, root = form) => root.querySelector(selector);

    const links = all('[data-open]');
    const open = (name) => {
        const link = links.find((l) => l.dataset.open === name) || links[0];
        all('.set-pane').forEach((pane) => pane.classList.toggle('is-open', pane.dataset.pane === link.dataset.open));
        links.forEach((l) => (l === link ? l.setAttribute('aria-current', 'true') : l.removeAttribute('aria-current')));
        link.parentElement.scrollLeft = link.offsetLeft - link.parentElement.clientWidth / 2 + link.clientWidth / 2;
        history.replaceState(null, '', '#' + link.dataset.open);
        try { sessionStorage.setItem('partsTab', link.dataset.open); } catch (e) { /* private window */ }
    };
    links.forEach((link) => link.addEventListener('click', (e) => {
        e.preventDefault();
        open(link.dataset.open);
        scrollTo({ top: 0 });
    }));

    /* What differs from the opened page. The order of rows counts. */
    const picture = () => JSON.stringify([...new FormData(form)].map(([name, value]) => [name.replace(/\]\[\w+\]\[/, ']['), value instanceof File ? value.name + value.size : value]));
    const start = picture();
    const bar = one('.set-save');
    let dirty = false;
    const count = () => {
        dirty = picture() !== start;
        bar.dataset.state = dirty ? 'dirty' : 'clean';
        one('[data-clean]', bar).hidden = dirty;
        one('[data-dirty]', bar).hidden = !dirty;
        one('[data-undo]', bar).hidden = !dirty;
    };

    /* Lists. Rows are sent in the order they stand in, so nothing is renumbered. */
    all('[data-arrange]').forEach((box) => {
        const list = one('ol', box);
        let next = Number(box.dataset.next);
        list.addEventListener('click', (e) => {
            const button = e.target.closest('button');
            const row = button?.closest('li');
            if (!row) return;
            if (button.hasAttribute('data-remove')) {
                (row.nextElementSibling || row.previousElementSibling)?.querySelector('button:not(:disabled), input:not([type=hidden])')?.focus();
                row.remove();
            } else if (button.hasAttribute('data-up')) {
                const before = row.previousElementSibling;
                if (before && !one('[data-up]', before).disabled) before.before(row);
            } else {
                row.nextElementSibling?.after(row);
            }
            all('.is-moved').forEach((r) => r.classList.remove('is-moved'));
            if (row.isConnected) {
                row.classList.add('is-moved');
                button.focus();
            }
            count();
        });
        one('[data-add]', box)?.addEventListener('click', () => {
            const row = document.createElement('template');
            row.innerHTML = one('template', box).innerHTML.replaceAll('__INDEX__', `${next++}`).trim();
            list.append(row.content);
            one('input[type=text]', list.lastElementChild).focus();
            count();
        });
    });

    /* Colours */
    const look = one('[data-look]');
    const paint = () => all('[data-color]').forEach((c) => look.style.setProperty('--p-' + c.dataset.color, c.value));
    one('[data-reset]').addEventListener('click', () => {
        if (!confirm(form.dataset.ask)) return;
        all('[data-color], [data-pane=theme] select').forEach((el) => (el.value = el.dataset.base));
        paint();
        count();
    });

    /* Pictures */
    all('[data-picture]').forEach((box) => {
        const image = one('img', box);
        const old = image.src;
        one('input[type=file]', box).addEventListener('change', (e) => (image.src = e.target.files[0] ? URL.createObjectURL(e.target.files[0]) : old));
    });

    ['input', 'change'].forEach((type) => form.addEventListener(type, () => { paint(); count(); }));
    let leaving = false;
    form.addEventListener('submit', () => (leaving = true));
    one('[data-undo]').addEventListener('click', () => {
        leaving = true;
        location.reload();
    });
    addEventListener('beforeunload', (e) => dirty && !leaving && e.preventDefault());
    addEventListener('pageshow', () => (leaving = false));

    let first = location.hash.slice(1);
    try { first ||= sessionStorage.getItem('partsTab') || ''; } catch (e) { /* private window */ }
    addEventListener('hashchange', () => open(location.hash.slice(1)));
    form.reset();
    open(first);
    paint();
})();
