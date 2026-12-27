{{-- Night theme. Each stylesheet has a generated "<name>.dark.css" mirror (npm run theme).
     Visitors in day mode download none of them; in night mode they are written here, in
     the same order as their sources and before first paint, so the page never flashes white. --}}
@php
    $darkSheets = [];
    foreach (glob(public_path('assets/frontend/css/*.dark.css')) as $sheet) {
        $darkSheets[basename($sheet, '.dark.css')] = substr(md5_file($sheet), 0, 10);
    }
@endphp
<meta name="theme-color" content="#041b2d">
<link rel="stylesheet" href="{{ asset('assets/frontend/css/studio-night.css') . '?v=' . substr(md5_file(public_path('assets/frontend/css/studio-night.css')), 0, 10) }}">
<script>
(function (d) {
    var root = d.documentElement, base = @json(asset('assets/frontend/css')) + '/', sheets = @json($darkSheets), KEY = 'cord-theme', loaded = false, busy = false;
    function saved() { try { return localStorage.getItem(KEY) === 'dark' ? 'dark' : 'light'; } catch (e) { return 'light'; } }
    // Mirrors of the stylesheets this page uses, in document order.
    function mirrors() {
        var list = [];
        d.querySelectorAll('link[rel="stylesheet"]').forEach(function (l) {
            var path = l.href.split('?')[0], name = path.split('/').pop().replace(/\.css$/, '');
            if (/\/build\/assets\/app-/.test(path)) name = 'vite-app';
            if (sheets[name] && list.indexOf(name) < 0) list.push(name);
        });
        return list.map(function (n) { return base + n + '.dark.css?v=' + sheets[n]; });
    }
    if (saved() === 'dark') {
        root.setAttribute('data-theme', 'dark');
        mirrors().forEach(function (h) { d.write('<link rel="stylesheet" data-night href="' + h + '">'); });
        loaded = true;
    }
    function load() {
        if (loaded) return Promise.resolve();
        return Promise.all(mirrors().map(function (h) {
            return new Promise(function (ok, fail) {
                var l = d.createElement('link');
                l.rel = 'stylesheet'; l.href = h; l.media = 'not all'; l.setAttribute('data-night', '');
                l.onload = ok; l.onerror = fail;
                d.head.appendChild(l);
            });
        })).then(function () { loaded = true; }, function (e) {
            d.querySelectorAll('link[data-night]').forEach(function (l) { l.remove(); });
            throw e;
        });
    }
    function apply(theme) {
        var dark = theme === 'dark';
        d.querySelectorAll('link[data-night]').forEach(function (l) { l.media = dark ? 'all' : 'not all'; });
        if (dark) root.setAttribute('data-theme', 'dark'); else root.removeAttribute('data-theme');
        sync();
    }
    function sync() {
        var dark = root.getAttribute('data-theme') === 'dark';
        d.querySelectorAll('[data-cord-theme]').forEach(function (b) { b.setAttribute('aria-pressed', String(dark)); });
    }
    function toggle(button) {
        if (busy) return;
        busy = true;
        var next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
        var done = function () { busy = false; root.classList.remove('theme-vt', 'theme-still'); };
        load().then(function () {
            try { localStorage.setItem(KEY, next); } catch (e) {}
            // Colours must land at once: the wave is the only motion.
            root.classList.add('theme-still');
            if (!d.startViewTransition || matchMedia('(prefers-reduced-motion: reduce)').matches) {
                apply(next); requestAnimationFrame(function () { requestAnimationFrame(done); }); return;
            }
            var r = button.getBoundingClientRect(), x = r.left + r.width / 2, y = r.top + r.height / 2;
            root.style.setProperty('--wave-x', x + 'px'); root.style.setProperty('--wave-y', y + 'px');
            root.style.setProperty('--wave-end', Math.ceil(Math.hypot(Math.max(x, innerWidth - x), Math.max(y, innerHeight - y)) + 160) + 'px');
            root.classList.add('theme-vt');
            var v = d.startViewTransition(function () { apply(next); });
            v.ready.catch(function () {});
            v.finished.then(done, done);
        }).catch(done);
    }
    d.addEventListener('click', function (e) { var b = e.target.closest && e.target.closest('[data-cord-theme]'); if (b) toggle(b); });
    d.addEventListener('DOMContentLoaded', sync);
    // A page transition the browser skips is not an error worth reporting.
    addEventListener('unhandledrejection', function (e) { if (e.reason instanceof DOMException && /transition/i.test(e.reason.message)) e.preventDefault(); });
    // Other tabs, and pages restored from the back/forward cache, follow the last choice.
    function follow() { var t = saved(); if ((root.getAttribute('data-theme') || 'light') !== t) load().then(function () { apply(t); }, function () {}); }
    addEventListener('storage', function (e) { if (e.key === KEY) follow(); });
    addEventListener('pageshow', function (e) { if (e.persisted) follow(); });
})(document);
</script>
