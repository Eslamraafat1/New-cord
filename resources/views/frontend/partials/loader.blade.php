{{-- Branded preloader, shown once per browser session (first page view only).
     Later page loads get html.cord-seen from the <head> script in the master
     layout, so this never paints again and pages arrive through the View
     Transition defined there. Self-contained (inline CSS + JS), reads no layout,
     and always removes itself: hard stop at 3.4s, hidden without JavaScript. --}}
<style>
.cord-loader{position:fixed;inset:0;z-index:2147483600;display:grid;place-items:center;color:#fff;pointer-events:all;font-family:"Bricolage Grotesque",var(--font-display,system-ui),sans-serif}
html.cord-seen .cord-loader{display:none}
.cord-loader__cols{position:absolute;inset:0;display:flex}
.cord-loader__cols i{flex:1;background:#031a2b;transform-origin:50% 0;transition:transform .8s cubic-bezier(.77,0,.18,1)}
.cord-loader__cols i:nth-child(even){background:#04203a}
.cord-loader__cols i:nth-child(2){transition-delay:.05s}.cord-loader__cols i:nth-child(3){transition-delay:.1s}.cord-loader__cols i:nth-child(4){transition-delay:.15s}.cord-loader__cols i:nth-child(5){transition-delay:.2s}
.cord-loader__inner{position:relative;width:min(1100px,88vw);opacity:0;transition:opacity .35s ease,transform .55s cubic-bezier(.7,0,.3,1)}
.cord-loader.is-ready .cord-loader__inner{opacity:1}
.cord-loader__word{position:relative;direction:ltr;font-weight:800;font-size:clamp(84px,21vw,330px);line-height:.82;letter-spacing:-.05em;user-select:none}
.cord-loader__ghost{display:block;color:transparent;-webkit-text-stroke:1.5px rgba(255,255,255,.28)}
.cord-loader__fill{position:absolute;inset:0;clip-path:inset(calc(100% - var(--p,0%)) 0 0 0);background:linear-gradient(180deg,#f0a46c,#c3622a 60%);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent}
.cord-loader__meta{display:flex;justify-content:space-between;align-items:flex-end;margin-top:clamp(14px,2vw,26px);direction:ltr;font-weight:800;font-size:12px;letter-spacing:.34em;color:rgba(255,255,255,.6)}
.cord-loader__num{font-size:clamp(28px,3.4vw,52px);letter-spacing:-.03em;color:#fff;font-variant-numeric:tabular-nums}
.cord-loader__num small{font-size:.45em;color:#f0a46c;margin-inline-start:4px}
.cord-loader__bar{height:2px;margin-top:16px;background:rgba(255,255,255,.12);overflow:hidden}
.cord-loader__bar i{display:block;height:100%;transform:scaleX(var(--s,0));transform-origin:0 50%;background:linear-gradient(90deg,#c3622a,#f0a46c)}
.cord-loader__tag{position:absolute;bottom:clamp(22px,4vh,40px);inset-inline:0;text-align:center;font-weight:700;font-size:11px;letter-spacing:.3em;color:rgba(255,255,255,.4);transition:opacity .35s}
[dir="rtl"] .cord-loader__tag{letter-spacing:0;font-size:13px;font-family:"Alexandria",var(--font-display,system-ui),sans-serif}
.cord-loader.is-done{pointer-events:none}
.cord-loader.is-done .cord-loader__inner,.cord-loader.is-done .cord-loader__tag{opacity:0;transform:translateY(-60px)}
.cord-loader.is-done .cord-loader__cols i{transform:scaleY(0)}
@media (prefers-reduced-motion:reduce){.cord-loader{display:none}}
</style>
<noscript><style>.cord-loader{display:none}</style></noscript>
<div class="cord-loader" id="cordLoader" aria-hidden="true">
    <div class="cord-loader__cols"><i></i><i></i><i></i><i></i><i></i></div>
    <div class="cord-loader__inner">
        <div class="cord-loader__word"><span class="cord-loader__ghost">CORD</span><span class="cord-loader__fill">CORD</span></div>
        <div class="cord-loader__meta"><span>DIGITAL</span><span class="cord-loader__num"><b>000</b><small>%</small></span></div>
        <div class="cord-loader__bar"><i></i></div>
    </div>
    <span class="cord-loader__tag">{{ app()->getLocale() == 'ar' ? 'كورد ديجيتال' : 'CAIRO — NEW YORK' }}</span>
</div>
<script>
(function () {
  var el = document.getElementById('cordLoader'), html = document.documentElement;
  if (!el) return;
  if (html.classList.contains('cord-seen') || matchMedia('(prefers-reduced-motion: reduce)').matches) { el.remove(); return; }
  try { sessionStorage.setItem('cord-loaded', '1'); } catch (e) {}

  var MIN = 1000, CAP = 3000, t0 = performance.now(), shown = 0, ready = false, done = false, lastCheck = 0;
  var num = el.querySelector('.cord-loader__num b');

  function finish() {
    if (done) return;
    done = true;
    el.classList.add('is-ready', 'is-done');
    window.dispatchEvent(new Event('cord:loaded'));
    setTimeout(function () { el.remove(); }, 1100);
  }
  setTimeout(finish, CAP + 400);

  // Reveal the wordmark once its display face is available (no fallback-font flash).
  var showWord = function () { el.classList.add('is-ready'); };
  if (document.fonts && document.fonts.load) document.fonts.load('800 1em "Bricolage Grotesque"').then(showWord, showWord);
  else showWord();
  setTimeout(showWord, 600);

  // Ready = window load, or DOM parsed with every eager image decoded. Only cheap
  // property reads here: no layout is forced while the page is still building.
  addEventListener('load', function () { ready = true; });
  function pageReady() {
    if (document.readyState === 'loading') return false;
    for (var i = 0, imgs = document.images; i < imgs.length; i++) {
      if (imgs[i].loading !== 'lazy' && !imgs[i].complete) return false;
    }
    return true;
  }

  (function tick(now) {
    if (done) return;
    var elapsed = now - t0;
    if (!ready && now - lastCheck > 150) { lastCheck = now; ready = pageReady(); }
    var target = ready || elapsed > CAP ? 100 : 90 * (1 - Math.exp(-elapsed / 650));
    shown += (target - shown) * 0.14;
    if (target === 100 && shown > 99.5) shown = 100;
    num.textContent = ('00' + Math.round(shown)).slice(-3);
    el.style.setProperty('--p', shown + '%');
    el.style.setProperty('--s', shown / 100);
    if (shown === 100 && elapsed >= MIN) { setTimeout(finish, 120); return; }
    requestAnimationFrame(tick);
  })(t0);
})();
</script>
