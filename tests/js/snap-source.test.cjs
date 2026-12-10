// Runs the inline ik-snap-source script from partials/analytics.blade.php against a tiny DOM.
// Usage: node tests/js/snap-source.test.cjs   (exit 0 = all passed)
const fs = require('fs');
const path = require('path');
const vm = require('vm');
const assert = require('assert');
const { makeEnv, MutationObserver, flush } = require('./snap-source-harness.cjs');

const blade = fs.readFileSync(path.join(__dirname, '..', '..', 'resources', 'views', 'partials', 'analytics.blade.php'), 'utf8');
const m = blade.match(/\/\* ik-snap-source:start \*\/([\s\S]*?)\/\* ik-snap-source:end \*\//);
if (!m) { console.error('ik-snap-source block not found'); process.exit(1); }
const script = m[1];

function load(opts) {
  const env = makeEnv(opts);
  const ctx = { window: env.window, document: env.document, URLSearchParams, MutationObserver, console };
  vm.createContext(ctx);
  vm.runInContext(script, ctx);
  return env;
}

const WA = 'https://wa.me/966554966258?text=' + encodeURIComponent('السلام عليكم، أرغب بحجز حصة رياضيات للمرحلة الابتدائية عبر إنسكولا (الحصة 35 ريال)').replace(/[!'()*]/g, c => '%' + c.charCodeAt(0).toString(16).toUpperCase());
const textOf = url => decodeURIComponent(new URL(url).searchParams.get('text') || '');

let passed = 0;
function test(name, fn) { fn(); passed++; console.log('ok - ' + name); }

test('tag is appended once, URL-encoded like PHP rawurlencode', () => {
  const env = load({ search: '?utm_source=snapchat' });
  const out = env.window.InskolaSnapSource.tagWhatsAppUrl(WA);
  assert.ok(textOf(out).endsWith(' (SNAP1)'), textOf(out));
  assert.ok(out.endsWith('%20%28SNAP1%29'), out);
  assert.strictEqual(textOf(out), textOf(WA) + ' (SNAP1)');
  assert.strictEqual(env.window.InskolaSnapSource.tagWhatsAppUrl(out), out, 'no double tag');
});

test('non-WhatsApp URLs untouched; link without text gets text=(SNAP1)', () => {
  const env = load({ search: '?utm_source=snapchat' });
  const tag = env.window.InskolaSnapSource.tagWhatsAppUrl;
  assert.strictEqual(tag('#contact'), '#contact');
  assert.strictEqual(tag('https://example.com/?text=x'), 'https://example.com/?text=x');
  assert.strictEqual(tag('https://wa.me/966554966258'), 'https://wa.me/966554966258?text=%28SNAP1%29');
});

test('utm_source match is case-insensitive and stored in sessionStorage', () => {
  for (const q of ['?utm_source=snapchat', '?utm_source=Snapchat', '?utm_campaign=x&utm_source=SNAPCHAT']) {
    const env = load({ search: q });
    assert.strictEqual(env.window.InskolaSnapSource.isSnap(), true, q);
    assert.strictEqual(env.storage.get('ik_src'), 'snapchat', q);
  }
  for (const q of ['', '?utm_source=google', '?utm_source=snapchatx']) {
    const env = load({ search: q });
    assert.strictEqual(env.window.InskolaSnapSource.isSnap(), false, q);
    assert.strictEqual(env.storage.has('ik_src'), false, q);
  }
});

test('snap landing: all WhatsApp links on the page get the tag (hero, form, thanks, sticky bar, float, data-wa-url)', () => {
  const env = load({ search: '?utm_source=snapchat&utm_medium=paid' });
  const hero = env.body.appendChild(new env.El('a', { href: WA, 'data-analytics-event': 'click_whatsapp' }));
  const form = env.body.appendChild(new env.El('form', { 'data-wa-url': WA }));
  const formWa = form.appendChild(new env.El('a', { href: WA }));
  const thanks = env.body.appendChild(new env.El('a', { href: WA }));
  const bar = env.body.appendChild(new env.El('a', { href: WA, class: 'ik-bar-wa' }));
  const float = env.body.appendChild(new env.El('a', { href: 'https://wa.me/966554966258' }));
  const book = env.body.appendChild(new env.El('a', { href: '#contact' }));
  env.domReady();
  for (const el of [hero, formWa, thanks, bar]) assert.ok(el.getAttribute('href').endsWith('%20%28SNAP1%29'));
  assert.strictEqual(form.getAttribute('data-wa-url'), hero.getAttribute('href'));
  assert.strictEqual(float.getAttribute('href'), 'https://wa.me/966554966258?text=%28SNAP1%29');
  assert.strictEqual(book.getAttribute('href'), '#contact');
  assert.strictEqual(hero.getAttribute('data-analytics-event'), 'click_whatsapp');
});

test('source persists on later pages in the same session (no utm in URL)', () => {
  const first = load({ search: '?utm_source=snapchat' });
  const later = load({ search: '', storage: first.storage });
  assert.strictEqual(later.window.InskolaSnapSource.isSnap(), true);
  const a = later.body.appendChild(new later.El('a', { href: WA }));
  later.domReady();
  assert.ok(textOf(a.getAttribute('href')).endsWith(' (SNAP1)'));
});

test('regular visitors: links unchanged', () => {
  const env = load({ search: '?utm_source=google' });
  const a = env.body.appendChild(new env.El('a', { href: WA }));
  const f = env.body.appendChild(new env.El('form', { 'data-wa-url': WA }));
  env.domReady();
  a.setAttribute('href', WA);
  const dyn = env.body.appendChild(new env.El('a', { href: WA }));
  flush();
  env.fire('click', a, true);
  assert.strictEqual(a.getAttribute('href'), WA);
  assert.strictEqual(f.getAttribute('data-wa-url'), WA);
  assert.strictEqual(dyn.getAttribute('href'), WA);
});

test('links added or rewritten later (e.g. subject change) are tagged, without duplicates', () => {
  const env = load({ search: '?utm_source=snapchat' });
  env.domReady();
  const dyn = env.body.appendChild(new env.El('a', { href: WA }));
  flush();
  assert.ok(textOf(dyn.getAttribute('href')).endsWith(' (SNAP1)'));
  const other = 'https://wa.me/966554966258?text=' + encodeURIComponent('حصة علوم');
  dyn.setAttribute('href', other);
  flush();
  assert.strictEqual(textOf(dyn.getAttribute('href')), 'حصة علوم (SNAP1)');
  const form = env.body.appendChild(new env.El('form', { 'data-wa-url': other }));
  flush();
  assert.strictEqual(textOf(form.getAttribute('data-wa-url')), 'حصة علوم (SNAP1)');
});

test('click capture tags a link before navigation', () => {
  const env = load({ search: '?utm_source=snapchat' });
  env.domReady();
  const a = new env.El('a', { href: WA });
  env.body.children.push(a); a.parent = env.body; // inserted without observer notification
  env.fire('click', a, true);
  assert.ok(textOf(a.getAttribute('href')).endsWith(' (SNAP1)'));
});

console.log(passed + ' JS checks passed');