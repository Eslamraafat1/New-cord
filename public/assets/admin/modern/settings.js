// Site settings: sections, live previews, click-to-edit texts, pictures, search and the save bar.
(() => {
    const form = document.getElementById('settings');
    const arabic = document.documentElement.lang === 'ar';
    const all = (selector, root = form) => [...root.querySelectorAll(selector)];
    const one = (selector, root = form) => root.querySelector(selector);
    const field = (name) => form.elements[name];
    const press = (buttons, chosen) => buttons.forEach((b) => b.setAttribute('aria-pressed', String(b === chosen)));

    /* Sections */
    const links = all('[data-open]');
    const open = (name) => {
        const link = links.find((l) => l.dataset.open === name);
        if (!link) return;
        closeEditor();
        all('.set-pane').forEach((pane) => pane.classList.toggle('is-open', pane.dataset.pane === name));
        links.forEach((l) => (l === link ? l.setAttribute('aria-current', 'true') : l.removeAttribute('aria-current')));
        link.parentElement.scrollLeft = link.offsetLeft - link.parentElement.clientWidth / 2 + link.clientWidth / 2;
        history.replaceState(null, '', '#' + name);
        try { localStorage.setItem('settingsTab', name); } catch (e) { /* private window */ }
    };
    form.addEventListener('click', (e) => {
        const link = e.target.closest('[data-open]');
        if (!link) return;
        e.preventDefault();
        open(link.dataset.open);
        scrollTo({ top: 0 });
    });

    /* Previews that repeat what is typed */
    const footer = one('[data-footer]');
    const mirror = () => {
        all('[data-mirror]').forEach((el) => {
            const source = field(el.dataset.mirror.replace('*', footer.dataset.side));
            el.textContent = source?.value.trim() || '—';
        });
        all('[data-count]').forEach((el) => {
            const size = field(el.dataset.count).value.trim().length;
            el.textContent = `${size} / ${el.dataset.limit}`;
            el.classList.toggle('over', size > el.dataset.limit);
        });
        all('[data-visit]').forEach((a) => {
            const url = field(a.dataset.visit).value.trim();
            a.hidden = !/^https?:\/\//i.test(url);
            a.href = a.hidden ? '#' : url;
        });
    };
    all('button[data-side]', footer).forEach((b, i, buttons) => b.addEventListener('click', () => {
        footer.dataset.side = b.dataset.side;
        footer.dir = b.dataset.side === 'ar' ? 'rtl' : 'ltr';
        press(buttons, b);
        mirror();
    }));

    /* Map: accepts the address or the whole embed code */
    const map = field('contact_us_map');
    const showMap = () => {
        const frame = one('[data-map]');
        const good = /^https:\/\/(www\.)?google\.com\/maps\/embed/.test(map.value);
        frame.hidden = !good;
        if (good && frame.src !== map.value) frame.src = map.value;
    };
    map.addEventListener('input', () => {
        const code = map.value.match(/<iframe[^>]*\ssrc=["']([^"']+)["']/i);
        if (code) map.value = code[1].replace(/&amp;/g, '&');
        showMap();
    });
    showMap();

    /* What has changed since the page opened */
    const start = new Map();
    const changed = new Set();
    const bar = one('.set-save');
    const count = () => {
        const dirty = changed.size > 0;
        bar.dataset.state = dirty ? 'dirty' : 'clean';
        one('[data-clean]', bar).hidden = dirty;
        one('[data-dirty]', bar).hidden = !dirty;
        one('[data-undo]', bar).hidden = !dirty;
        one('[data-dirty] b', bar).textContent = changed.size;
    };
    const note = (key, differs) => {
        differs ? changed.add(key) : changed.delete(key);
        count();
    };
    const check = (el) => note(el.name, el.type === 'file' ? el.files.length > 0 : el.value !== (start.get(el.name) ?? ''));
    all('input[name], textarea[name]').forEach((el) => el.type !== 'file' && start.set(el.name, el.value));
    form.addEventListener('input', (e) => {
        if (!e.target.name) return;
        check(e.target);
        mirror();
    });

    /* Formatted texts: read them as they look, click to edit. Untouched texts are never rewritten. */
    const reading = (html) => {
        const box = document.createElement('template');
        box.innerHTML = html;
        box.content.querySelectorAll('script, style, iframe, object, embed, form').forEach((el) => el.remove());
        box.content.querySelectorAll('*').forEach((el) => [...el.attributes].forEach((a) => {
            if (/^on/i.test(a.name) || /^\s*(javascript|data):/i.test(a.value)) el.removeAttribute(a.name);
        }));
        return box.content;
    };
    const paint = (area) => {
        const view = area.previousElementSibling;
        view.replaceChildren(reading(area.value));
        // Blank lines at the end only leave a gap here; the text itself keeps them.
        while (view.lastChild && !view.lastChild.textContent.trim() && !view.lastChild.querySelector?.('img')) view.lastChild.remove();
        const empty = !view.textContent.trim() && !view.querySelector('img');
        view.classList.toggle('is-empty', empty);
        if (empty) {
            const hint = document.createElement('bdi');
            hint.textContent = arabic ? 'فاضي. دوس علشان تكتب.' : 'Empty. Click to write.';
            view.replaceChildren(hint);
        }
    };
    const dress = (area) => {
        const view = document.createElement('div');
        view.className = 'set-view' + (area.dataset.rich === 'tall' ? ' is-tall' : '');
        view.dir = area.dir;
        view.tabIndex = 0;
        view.setAttribute('role', 'button');
        view.setAttribute('aria-label', (arabic ? 'عدّل: ' : 'Edit: ') + area.getAttribute('aria-label'));
        area.before(view);
        area.hidden = true;
        paint(area);
        view.addEventListener('click', (e) => {
            e.preventDefault();
            if (!String(getSelection())) edit(area);
        });
        view.addEventListener('keydown', (e) => {
            if (e.key !== 'Enter' && e.key !== ' ') return;
            e.preventDefault();
            edit(area);
        });
    };
    const canEdit = typeof jQuery !== 'undefined' && !!jQuery.fn.summernote;
    let editor = null;
    const readEditor = () => {
        const code = jQuery(editor.area).summernote('code');
        if (code === editor.before) return editor.value;
        const box = reading(code);
        // An emptied editor still holds an empty paragraph.
        return !box.textContent.replace(/\u00a0/g, ' ').trim() && !box.querySelector('img, a') ? '' : code;
    };
    function closeEditor() {
        if (!editor) return;
        const { area } = editor;
        const $area = jQuery(area);
        if ($area.summernote('codeview.isActivated')) $area.summernote('codeview.deactivate');
        const value = readEditor();
        $area.summernote('destroy');
        editor = null;
        area.value = value;
        area.hidden = true;
        area.previousElementSibling.hidden = false;
        paint(area);
        check(area);
    }
    const edit = (area) => {
        if (editor?.area === area) return;
        closeEditor();
        const tall = area.dataset.rich === 'tall';
        const value = area.value;
        area.previousElementSibling.hidden = true;
        jQuery(area).summernote({
            minHeight: tall ? 360 : 80,
            toolbar: [
                ...(tall ? [['style', ['style']]] : []),
                ['font', ['bold', 'italic', 'underline', 'clear']],
                ['size', ['fontsize', 'color']],
                ['para', ['ul', 'ol', 'paragraph']],
                ['insert', tall ? ['link', 'table'] : ['link']],
                ['view', ['codeview']],
            ],
            styleTags: ['p', 'h2', 'h3'],
            fontSizes: ['12', '14', '16', '18', '20', '24', '28', '32'],
            disableDragAndDrop: true,
            tooltip: false,
            callbacks: { onChange: () => editor?.area === area && note(area.name, readEditor() !== (start.get(area.name) ?? '')) },
        });
        const box = area.nextElementSibling;
        const page = one('.note-editable', box);
        page.dir = area.dir;
        page.setAttribute('role', 'textbox');
        page.setAttribute('aria-multiline', 'true');
        page.setAttribute('aria-label', area.getAttribute('aria-label'));
        editor = { area, value, before: jQuery(area).summernote('code') };
        page.focus({ preventScroll: true });
        getSelection().selectAllChildren(page);
        getSelection().collapseToEnd();
    };
    if (canEdit) all('textarea[data-rich]').forEach(dress);
    // A click anywhere else puts the text back to reading. Its own menus and link box do not count.
    document.addEventListener('mousedown', (e) => {
        if (editor && !e.target.closest('.note-editor, .note-modal, .note-popover, .set-save')) closeEditor();
    });

    /* Vision and mission points */
    all('[data-list]').forEach((list) => {
        const rows = one('ol', list);
        let next = Number(list.dataset.next);
        one('[data-add]', list).addEventListener('click', () => {
            const row = document.createElement('template');
            row.innerHTML = one('template', list).innerHTML.replaceAll('__INDEX__', next++).trim();
            const item = row.content.firstElementChild;
            rows.append(item);
            if (!canEdit) return;
            all('textarea', item).forEach(dress);
            edit(one('textarea', item));
        });
        rows.addEventListener('click', (e) => {
            const button = e.target.closest('[data-remove]');
            if (!button) return;
            closeEditor();
            const row = button.closest('li');
            all('textarea', row).forEach((area) => note(area.name, start.has(area.name)));
            row.remove();
        });
    });

    /* Social accounts. The eight the site has are emptied and hidden; the others are rows of their own. */
    const nets = one('[data-nets]');
    const accounts = one('ul', nets);
    let nextAccount = Number(nets.dataset.next);
    nets.addEventListener('click', (e) => {
        const add = e.target.closest('[data-net-add]')?.dataset.netAdd;
        const remove = e.target.closest('[data-net-remove]');
        if (add) {
            let card = all('li[hidden]', accounts).find((li) => li.dataset.net === add);
            if (card) {
                card.hidden = false;
                const url = one('[data-net-url]', card);
                url.value = start.get(url.name) ?? '';
                check(url);
            } else {
                const row = document.createElement('template');
                row.innerHTML = one(`template[data-net="${add}"]`, nets).innerHTML.replaceAll('__INDEX__', nextAccount++).trim();
                card = row.content.firstElementChild;
            }
            accounts.append(card);
            mirror();
            card.scrollIntoView({ block: 'center' });
            one('input:not([type=hidden])', card).focus({ preventScroll: true });
        } else if (remove) {
            const card = remove.closest('li');
            const url = one('[data-net-url]', card);
            if (url.name === card.dataset.net) {
                url.value = '';
                check(url);
                card.hidden = true;
            } else {
                all('[name]', card).forEach((el) => note(el.name, start.has(el.name)));
                card.remove();
            }
            one('[data-net-add]', nets).focus({ preventScroll: true });
        }
    });

    // A link typed without https://, or a phone number for WhatsApp, becomes a full link.
    nets.addEventListener('change', (e) => {
        const url = e.target;
        if (!url.matches('[data-net-url]')) return;
        const text = url.value.trim();
        const digits = text.replace(/[\s()+-]/g, '');
        if (url.closest('li').dataset.net === 'whatsapp' && /^\d{8,15}$/.test(digits)) {
            url.value = 'https://wa.me/' + digits.replace(/^00/, '').replace(/^01(?=\d{9}$)/, '201');
        } else {
            url.value = /^[^\s:/]+\.\S+$/.test(text) ? 'https://' + text : text;
        }
        check(url);
        mirror();
    });
    // Saving from another section with a wrong link: show it.
    nets.addEventListener('invalid', () => open('social'), true);

    /* Pictures */
    all('[data-picture]').forEach((box) => {
        const input = one('input', box);
        const picture = one('img', box);
        const old = picture.getAttribute('src');
        const undo = one('.set-image__undo', box);
        const twins = [picture, ...all(`img[data-image="${input.id.slice(2)}"]`)];
        const show = () => {
            const file = input.files[0];
            const src = file ? URL.createObjectURL(file) : old;
            twins.forEach((img) => (img.src = src));
            undo.hidden = !file;
            check(input);
        };
        input.addEventListener('change', show);
        undo.addEventListener('click', () => {
            input.value = '';
            show();
            input.focus();
        });
        ['dragover', 'dragleave', 'drop'].forEach((type) => box.addEventListener(type, (e) => {
            e.preventDefault();
            box.classList.toggle('is-over', type === 'dragover');
            const file = type === 'drop' && [...e.dataTransfer.files].find((f) => f.type.startsWith('image/'));
            if (!file) return;
            const drop = new DataTransfer();
            drop.items.add(file);
            input.files = drop.files;
            show();
        }));
    });

    /* Privacy policy: one language at a time */
    all('[data-tabs]').forEach((box) => {
        const show = (side) => {
            closeEditor();
            press(all('[data-tab]', box), one(`[data-tab=${side}]`, box));
            all('[data-page]', box).forEach((page) => (page.hidden = page.dataset.page !== side));
        };
        all('[data-tab]', box).forEach((b) => b.addEventListener('click', () => show(b.dataset.tab)));
        box.showSide = show;
        if (arabic) show('ar');
    });

    /* Search */
    const input = document.getElementById('set-find');
    const list = input.nextElementSibling;
    const none = list.nextElementSibling;
    const plain = (text) => text.toLowerCase().replace(/[أإآ]/g, 'ا').replace(/ة/g, 'ه').replace(/ى/g, 'ي').replace(/\s+/g, ' ').trim();
    const go = (el) => {
        open(el.closest('[data-pane]').dataset.pane);
        list.hidden = true;
        el.closest('details')?.setAttribute('open', '');
        const page = el.closest('[data-page]');
        page?.closest('[data-tabs]').showSide(page.dataset.page);
        const spot = el.closest('[data-picture], .set-numbers label, .set-net, .set-side-field, .set-field') || el.parentElement;
        spot.scrollIntoView({ block: el.dataset.rich === 'tall' ? 'start' : 'center' });
        spot.classList.add('is-found');
        setTimeout(() => spot.classList.remove('is-found'), 2500);
        (el.dataset.rich !== undefined && canEdit ? el.previousElementSibling : el).focus({ preventScroll: true });
    };
    const search = () => {
        const words = plain(input.value).split(' ').filter(Boolean);
        const hits = words.length ? all('[data-find]').filter((el) => !el.closest('li[hidden]')).map((el) => {
            const text = el.type === 'file' ? '' : el.dataset.rich !== undefined ? reading(el.value).textContent : el.value;
            const place = links.find((l) => l.dataset.open === el.closest('[data-pane]').dataset.pane).querySelector('b').textContent;
            return { el, text, place, all: plain(`${el.dataset.find} ${place} ${el.name} ${text}`) };
        }).filter((hit) => words.every((w) => hit.all.includes(w))) : [];
        list.replaceChildren(...hits.map((hit) => {
            const button = document.createElement('button');
            button.type = 'button';
            button.append(...[['b', hit.el.dataset.find], ['small', hit.place], ['span', hit.text.trim().slice(0, 120)]].map(([tag, text]) => {
                const el = document.createElement(tag);
                el.dir = 'auto';
                el.textContent = text;
                return el;
            }));
            button.addEventListener('click', () => go(hit.el));
            const row = document.createElement('li');
            row.append(button);
            return row;
        }));
        list.hidden = !hits.length;
        none.hidden = !words.length || hits.length > 0;
    };
    input.addEventListener('input', search);
    input.addEventListener('focus', () => input.value && search());
    input.parentElement.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') list.hidden = true;
        // Enter opens the first result instead of saving the form.
        if (e.key === 'Enter' && e.target === input) {
            e.preventDefault();
            one('button', list)?.click();
        }
    });
    document.addEventListener('click', (e) => input.parentElement.contains(e.target) || (list.hidden = true));

    /* Saving. Only what was edited is sent: a setting goes whole (both languages, all points of a list) or not at all. */
    const base = (name) => name.replace(/^has_/, '').replace(/(^images\[.*)|\[.*/, '$1');
    form.addEventListener('formdata', (e) => {
        const edited = new Set([...changed].map(base));
        [...new Set(e.formData.keys())].forEach((name) => name !== '_token' && !edited.has(base(name)) && e.formData.delete(name));
    });
    let leaving = false;
    form.addEventListener('submit', () => {
        closeEditor();
        leaving = true;
    });
    one('[data-undo]').addEventListener('click', () => {
        leaving = true;
        location.reload();
    });
    addEventListener('beforeunload', (e) => {
        if (changed.size && !leaving) e.preventDefault();
    });
    // Coming back with the browser's Back button: count again.
    addEventListener('pageshow', () => (leaving = false));

    let first = location.hash.slice(1);
    try { first ||= localStorage.getItem('settingsTab') || ''; } catch (e) { /* private window */ }
    open(first);
    mirror();
})();
