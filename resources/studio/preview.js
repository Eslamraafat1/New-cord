// Runs inside the page being edited (visual editor only). Marks what the pointer
// is over, reports clicks on texts to the studio, and never changes the page.
(() => {
    if (window.parent === window) return;
    const send = (type, data = {}) => window.parent.postMessage({ studio: true, type, ...data }, location.origin);
    let editing = true;
    let hoverBox;
    let pickBox;
    let picked = null;

    const box = (style) => {
        const el = document.createElement('div');
        el.style.cssText = `position:fixed;z-index:2147483647;pointer-events:none;display:none;border-radius:6px;${style}`;
        document.documentElement.appendChild(el);
        return el;
    };
    const place = (el, target) => {
        const r = target && target.isConnected ? target.getBoundingClientRect() : null;
        if (!r || (!r.width && !r.height)) {
            el.style.display = 'none';
            return;
        }
        Object.assign(el.style, { display: 'block', left: `${r.left - 4}px`, top: `${r.top - 4}px`, width: `${r.width + 8}px`, height: `${r.height + 8}px` });
    };
    // Ids of texts a visitor can read; the rest are labels, alt texts and the like.
    let readable = new Set();
    const clickable = (el) => el.dataset?.studio
        && (/^(IMG|INPUT|TEXTAREA|SELECT|BUTTON|A)$/.test(el.tagName) || idsOf(el).some((id) => readable.has(id)));
    // Decorative layers often sit on top of the text, so look through them.
    const textAt = (x, y) => {
        for (const el of document.elementsFromPoint(x, y)) {
            for (let up = el, depth = 0; up && up !== document.body && depth < 5; up = up.parentElement, depth++) {
                if (clickable(up)) return up;
            }
        }
        return null;
    };
    const idsOf = (el) => el.dataset.studio.split(' ').map(Number);

    const swallow = (e) => {
        if (!editing) return;
        e.preventDefault();
        e.stopImmediatePropagation();
    };
    window.addEventListener('click', (e) => {
        if (!editing) {
            const link = e.target.closest?.('a[href]');
            if (link && link.origin === location.origin && !link.getAttribute('href').startsWith('#')) {
                const url = new URL(link.href);
                url.searchParams.set('__studio', '1');
                link.href = url.href;
                link.removeAttribute('target');
            }
            return;
        }
        swallow(e);
        const target = textAt(e.clientX, e.clientY);
        picked = target;
        place(pickBox, picked);
        if (target) send('pick', { ids: idsOf(target) });
    }, true);
    ['submit', 'dblclick', 'auxclick'].forEach((type) => window.addEventListener(type, swallow, true));
    window.addEventListener('mousemove', (e) => {
        if (editing) place(hoverBox, textAt(e.clientX, e.clientY));
    }, true);
    document.addEventListener('mouseleave', () => place(hoverBox, null));

    window.addEventListener('message', (e) => {
        if (e.origin !== location.origin || e.source !== window.parent || !e.data?.studio) return;
        if (e.data.type === 'mode') {
            editing = e.data.editing;
            place(hoverBox, null);
            if (!editing) place(pickBox, picked = null);
        } else if (e.data.type === 'show') {
            picked = [...document.querySelectorAll('[data-studio]')].find((el) => idsOf(el).includes(e.data.id) && el.getClientRects().length) || null;
            if (e.data.scroll) picked?.scrollIntoView({ block: 'center', behavior: 'smooth' });
            place(pickBox, picked);
        } else if (e.data.type === 'scroll') {
            window.scrollTo(0, e.data.y);
        }
    });

    document.addEventListener('DOMContentLoaded', () => {
        hoverBox = box('outline:2px dashed #c3622a;background:rgba(195,98,42,.08)');
        pickBox = box('outline:3px solid #c3622a;box-shadow:0 0 0 6px rgba(195,98,42,.22)');
        const follow = () => {
            if (picked) place(pickBox, picked);
            requestAnimationFrame(follow);
        };
        follow();
        const page = JSON.parse(document.getElementById('studio-data').textContent);
        readable = new Set(page.texts.filter((t) => t.kind.startsWith('text:')).map((t) => t.id));
        send('ready', { page, title: document.title });
    });
})();
