// Generates the navy "night" theme: one `<name>.dark.css` next to every stylesheet.
//
// Each output mirrors ONLY the colour-bearing declarations of its source, with the
// same selectors, order and media queries, so the cascade resolves exactly like the
// light theme and only colours differ. Colours are mapped by role:
//   surface (backgrounds): light neutrals become navy; dark and brand fills stay
//   ink     (text, icons): dark neutrals become pale blue-white; brand orange stays
//   line    (borders):     grey hairlines become translucent pale blue
// Custom properties get role twins (--x-ds / --x-di / --x-dl).
//
// Run after changing any stylesheet:  npm run theme
import fs from 'node:fs';
import path from 'node:path';
import postcss from 'postcss';

const css = 'public/assets/frontend/css/';
const files = [
  ...['ltr-new', 'rtl', 'creative-overrides', 'agency-system', 'project-concierge', 'agency-motion', 'agency-pages',
    'studio-design', 'portfolio-detail', 'studio-touches', 'studio-header', 'cord-forms', 'studio-polish', 'about-page',
    'case-study', 'polish-pages', 'polish-service', 'search-results', 'story-read', 'article-content', 'landing_page'].map((n) => `${css}${n}.css`),
];

const NAMED = { white: [255, 255, 255, 1], black: [0, 0, 0, 1], snow: [255, 250, 250, 1], ivory: [255, 255, 240, 1], whitesmoke: [245, 245, 245, 1], gray: [128, 128, 128, 1], grey: [128, 128, 128, 1], lightgray: [211, 211, 211, 1], lightgrey: [211, 211, 211, 1], darkgray: [169, 169, 169, 1], silver: [192, 192, 192, 1], navy: [0, 0, 128, 1] };
const COLOR = /#[0-9a-f]{3,8}\b|rgba?\([^()]*\)|hsla?\([^()]*\)|(?<![-\w#.])(?:white|black|snow|ivory|whitesmoke|gr[ae]y|lightgr[ae]y|darkgray|silver|navy)(?![-\w(])/gi;

function parse(c) {
  c = c.toLowerCase();
  if (NAMED[c]) return NAMED[c];
  if (c[0] === '#') {
    let h = c.slice(1);
    if (h.length < 5) h = [...h].map((x) => x + x).join('');
    if (h.length !== 6 && h.length !== 8) return null;
    return [0, 2, 4].map((i) => parseInt(h.slice(i, i + 2), 16)).concat(h.length === 8 ? parseInt(h.slice(6), 16) / 255 : 1);
  }
  if (/var|calc/.test(c)) return null;
  const n = c.match(/-?[\d.]+%?/g);
  if (!n || n.length < 3) return null;
  const a = n[3] === undefined ? 1 : n[3].endsWith('%') ? parseFloat(n[3]) / 100 : +n[3];
  if (c.startsWith('rgb')) return n.slice(0, 3).map((v) => (v.endsWith('%') ? parseFloat(v) * 2.55 : +v)).concat(a);
  return fromHsl(+parseFloat(n[0]), parseFloat(n[1]) / 100, parseFloat(n[2]) / 100).concat(a);
}
function fromHsl(h, s, l) {
  const f = (n) => { const k = (n + h / 30) % 12; return 255 * (l - s * Math.min(l, 1 - l) * Math.max(-1, Math.min(k - 3, 9 - k, 1))); };
  return [f(0), f(8), f(4)];
}
function toHsl([r, g, b]) {
  r /= 255; g /= 255; b /= 255;
  const mx = Math.max(r, g, b), mn = Math.min(r, g, b), l = (mx + mn) / 2, d = mx - mn;
  if (!d) return [0, 0, l];
  const s = d / (1 - Math.abs(2 * l - 1));
  const h = mx === r ? ((g - b) / d + 6) % 6 : mx === g ? (b - r) / d + 2 : (r - g) / d + 4;
  return [h * 60, s, l];
}
const out = (rgb, a) => (a >= 0.999
  ? '#' + rgb.map((v) => Math.round(v).toString(16).padStart(2, '0')).join('')
  : `rgba(${rgb.map((v) => Math.round(v)).join(',')},${+a.toFixed(3)})`);
const mix = (a, b, t) => a.map((v, i) => v + (b[i] - v) * Math.max(0, Math.min(1, t)));

const CARD = [16, 48, 77];   // pure white surfaces lift off the page
const PAGE = [8, 30, 50];    // off-white page bands
const EDGE = [27, 64, 97];   // mid-grey fills
const INK = [234, 242, 249];
const MUTED = [160, 183, 204];

export function surface(c) {
  const [r, g, b, a] = c, rgb = [r, g, b], [h, s, l] = toHsl(rgb);
  const chroma = Math.max(...rgb) - Math.min(...rgb);
  if (a < 0.5 && l > 0.5) return a < 0.02 ? null : null; // glass highlights already work on navy
  if (l < 0.6) return null;                               // dark and brand fills stay
  if (chroma > 70) return null;                           // saturated accents stay
  // tinted pastels keep a hint of their hue
  let to = l > 0.985 ? CARD : l > 0.9 ? mix(PAGE, CARD, (l - 0.94) / 0.045) : mix(EDGE, PAGE, (l - 0.7) / 0.2);
  if (chroma > 24 && s > 0.3) to = mix(to, fromHsl(h, 0.5, 0.3), 0.3);
  return out(to, a);
}
export function ink(c) {
  const [r, g, b, a] = c, rgb = [r, g, b], [h, s, l] = toHsl(rgb);
  const chroma = Math.max(...rgb) - Math.min(...rgb);
  if (a < 0.02) return null;
  const blue = h > 180 && h < 265;
  if (chroma > 60 && !blue) {                             // oranges, reds, greens
    return l < 0.46 ? out(fromHsl(h, Math.min(s, 0.8), 0.62), a) : null;
  }
  if (l > 0.72) return null;                              // already light
  if (blue && chroma > 75 && l > 0.2) return out(fromHsl(h, 0.75, 0.74), a);
  const to = mix(INK, MUTED, (l - 0.2) / 0.3);
  return out(to, a < 1 ? Math.min(1, a + 0.12) : 1);
}
export function line(c) {
  const [r, g, b, a] = c, rgb = [r, g, b], [h, , l] = toHsl(rgb);
  const chroma = Math.max(...rgb) - Math.min(...rgb);
  if (a < 0.02 || (chroma > 60 && !(h > 180 && h < 265 && l < 0.3))) return null;
  if (l > 0.55 && a < 0.6) return null;                   // light glass lines
  if (l > 0.97) return out(CARD, a);
  if (a < 0.6) return out([164, 200, 232], Math.min(0.5, a * 1.25 + 0.03));
  if (l > 0.55) return out([164, 200, 232], 0.2);
  return l < 0.3 ? out([164, 200, 232], 0.55) : out([164, 200, 232], 0.34);
}
// Logos are drawn for white: the brand pill and client-logo tiles stay light at night.
const KEEP = /\.(cx-brand|client-tile|client-mark|csx-logo|cwall__pill|cgrid__cell)(?![\w-])/;
const ROLES = { ds: surface, di: ink, dl: line };

// Selectors whose background paints their text (background-clip: text), even when a
// later rule (RTL, hover) only swaps the gradient.
const clipped = new Set();
const tail = (sel) => { const p = sel.trim().replace(/(?<!:):(before|after)\b/g, '::$1').split(/\s*[>+~]\s*|\s+/); const last = p.pop().replace(/:(?!:)[\w-]+(\([^)]*\))?/g, ''); return /[.#]/.test(last) ? last : `${p.pop()} ${last}`; };
const isClip = (n) => /background-clip$/.test(n.prop || '') && /text/.test(n.value);
// Text sitting on a fill that stays light (peach, sand) must stay dark.
const defs = new Map();
function onLightAccent(rule) {
  const bg = rule.nodes.findLast((n) => /^background(-color)?$/.test(n.prop || ''));
  if (!bg || rule.nodes.some(isClip)) return false;
  let v = bg.value.replace('!important', '').trim();
  for (let i = 0; i < 5 && v.startsWith('var('); i++) v = (defs.get(v.match(/--[\w-]+/)[0]) || '').trim();
  const c = v.match(COLOR)?.[0] === v ? parse(v) : null;
  return !!c && c[3] > 0.6 && toHsl(c)[2] > 0.6 && !surface(c);
}

function solid(value) {
  let v = value.trim();
  for (let i = 0; i < 5 && /^var\(--[\w-]+\)$/.test(v); i++) v = (defs.get(v.slice(4, -1)) || '').trim();
  return v.match(COLOR)?.[0] === v ? parse(v) : null;
}
function isPageBand(d) {
  if (d.prop !== 'background' || /::|:hover|:focus|button|input|select|btn|chip|pill|badge|body|html/i.test(d.parent.selector || 'html')) return false;
  const c = solid(d.value); if (!c || c[3] < 0.99) return false;
  const l = toHsl(c)[2];
  return l > 0.86 && l < 0.985 && !!surface(c);
}

function role(prop, decl) {
  const rule = decl.parent;
  if (rule.selectors?.every((x) => KEEP.test(x))) return 'keep';
  if (/^background(-|$)/.test(prop)) {
    const clip = rule.nodes.some(isClip) || /\btext\b/.test(decl.value) || rule.selectors?.some((x) => clipped.has(tail(x)));
    return clip || thin.has(rule) ? 'di' : 'ds';
  }
  if (/^(color|fill|stroke|caret-color|accent-color|text-decoration(-color)?|-webkit-text-(fill-color|stroke(-color)?))$/.test(prop)) return accent.has(rule) ? 'keep' : 'di';
  if (/^border(?!-(radius|image|collapse|spacing|.*radius))/.test(prop) || /^(outline|column-rule)/.test(prop)) return 'dl';
  if (/^(box-shadow|text-shadow)$/.test(prop)) return 'shadow';
  return null;
}
const splitUrls = (v, fn) => v.split(/(url\((?:"[^"]*"|'[^']*'|[^)]*)\))/).map((p, i) => (i % 2 ? p : fn(p))).join('');
function convert(value, r, colorVars) {
  if (r === 'keep') return value;
  if (r === 'shadow') {
    // hairline rings (0 0 0 Npx) follow the line role; soft drop shadows deepen on navy
    return splitUrls(value, (p) => p.replace(COLOR, (c) => {
      const v = parse(c); if (!v) return c;
      const l = toHsl(v)[2];
      return l < 0.35 && v[3] < 0.6 ? out([0, 8, 18], Math.min(0.6, v[3] * 1.9)) : l > 0.9 && v[3] > 0.6 ? out(CARD, v[3]) : c;
    }));
  }
  return splitUrls(value, (p) => twins(p.replace(COLOR, (c) => { const v = parse(c); return (v && ROLES[r](v)) || c; }), r, colorVars));
}
// var(--x) -> var(--x-<role>,var(--x)), balanced so nested fallbacks survive.
function twins(v, r, colorVars) {
  let res = '';
  for (let i = 0; i < v.length;) {
    if (!v.startsWith('var(', i)) { res += v[i++]; continue; }
    let depth = 1, j = i + 4;
    while (j < v.length && depth) { if (v[j] === '(') depth++; if (v[j] === ')') depth--; j++; }
    const inner = v.slice(i + 4, j - 1), comma = inner.indexOf(',');
    const name = (comma < 0 ? inner : inner.slice(0, comma)).trim();
    const self = 'var(' + name + (comma < 0 ? '' : ',' + twins(inner.slice(comma + 1), r, colorVars)) + ')';
    res += colorVars.has(name) ? `var(${name}-${r},${self})` : self;
    i = j;
  }
  return res;
}

files.push('resources/css/app.css');
const parsed = files.filter((f) => fs.existsSync(f)).map((f) => [f, postcss.parse(fs.readFileSync(f, 'utf8'), { from: f })]);
// Blade <style> blocks and inline styles may define tokens too; collect colour variables everywhere.
const colorVars = new Set();
for (let grew = true; grew;) {
  grew = false;
  for (const [, root] of parsed) root.walkDecls(/^--/, (d) => {
    if (colorVars.has(d.prop)) return;
    COLOR.lastIndex = 0;
    const refs = [...d.value.matchAll(/var\(\s*(--[\w-]+)/g)].some((m) => colorVars.has(m[1]));
    if (refs || (COLOR.test(d.value) && !/url\(/.test(d.value))) { colorVars.add(d.prop); grew = true; }
  });
}

for (const [, root] of parsed) {
  root.walkDecls(/^--/, (d) => { if (!defs.has(d.prop)) defs.set(d.prop, d.value); });
  root.walkRules((rule) => { if (rule.nodes.some(isClip)) rule.selectors.forEach((x) => clipped.add(tail(x))); });
}

// Facts about each rule, read before any declaration is rewritten.
const accent = new WeakSet(); // text on a light accent fill
const thinTails = new Set();
const bare = (sel) => tail(sel.replace(/\.is-[\w-]+|\[aria-[^\]]*\]/g, ''));
const thin = new WeakSet();   // hairlines, dots, burger bars: drawn with a background, but they are ink
for (const [, root] of parsed) root.walkRules((rule) => {
  if (onLightAccent(rule)) accent.add(rule);
  if (rule.nodes.some((n) => /^(width|height|inline-size|block-size)$/.test(n.prop || '') && /^(\d|\d\.\d+|\.\d+|10)px/.test(n.value) && parseFloat(n.value) > 0)) { thin.add(rule); rule.selectors.forEach((x) => thinTails.add(bare(x))); }
});
// State rules (.is-done, :hover) recolour a bar without repeating its size.
for (const [, root] of parsed) root.walkRules((rule) => { if (rule.selectors.every((x) => thinTails.has(bare(x)))) thin.add(rule); });

let total = 0;
for (const [file, root] of parsed) {
  root.walkComments((c) => c.remove());
  root.walkAtRules((a) => { if (/^(import|charset|font-face|property|view-transition)$/.test(a.name)) a.remove(); });
  root.walkAtRules(/keyframes$/, (a) => { COLOR.lastIndex = 0; if (!COLOR.test(a.toString()) && !/var\(--/.test(a.toString())) a.remove(); });
  root.walkDecls((d) => {
    if (d.parent.parent?.type === 'atrule' && /keyframes$/.test(d.parent.parent.name)) {
      const r = role(d.prop, d); if (r) d.value = convert(d.value, r, colorVars);
      return; // a keyframe keeps all its declarations
    }
    if (d.prop.startsWith('--')) {
      if (!colorVars.has(d.prop)) return d.remove();
      for (const r of ['ds', 'di', 'dl']) d.cloneBefore({ prop: `${d.prop}-${r}`, value: convert(d.value, r, colorVars) });
      return d.remove();
    }
    const r = role(d.prop, d);
    if (!r) return d.remove();
    const band = r === 'ds' && isPageBand(d);
    d.value = convert(d.value, r, colorVars);
    // Flat page bands get a slow navy swell; it fades out at both edges so neighbours meet seamlessly.
    if (band) d.cloneAfter({ prop: 'background-image', value: 'linear-gradient(180deg,transparent,rgba(26,84,132,.3) 50%,transparent)' });
  });
  for (let again = true; again;) { again = false; root.walk((n) => { if ((n.type === 'rule' || (n.type === 'atrule' && n.nodes)) && !n.nodes.length) { n.remove(); again = true; } }); }
  // compact output
  root.walk((n) => { n.raws.before = n.type === 'decl' ? '' : '\n'; n.raws.after = ''; if (n.type === 'decl') { n.raws.between = ':'; } else n.raws.between = ''; if ('semicolon' in n.raws) n.raws.semicolon = false; });
  const text = `/* Generated by tools/build-dark-theme.mjs from ${path.basename(file)} - do not edit */${root.toString()}\n`;
  // the Vite sheet has a hashed URL, so its mirror lives with the others
  fs.writeFileSync(file.startsWith('resources/') ? `${css}vite-app.dark.css` : file.replace(/\.css$/, '.dark.css'), text);
  total += text.length;
  console.log(path.basename(file), Math.round(text.length / 1024) + 'KB');
}
console.log('colour variables', colorVars.size, '| total', Math.round(total / 1024) + 'KB');
