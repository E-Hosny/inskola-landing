// Minimal DOM harness for the inline ik-snap-source script (no jsdom needed).
class El {
  constructor(tag, attrs = {}) { this.nodeType = 1; this.tagName = tag.toUpperCase(); this.attrs = { ...attrs }; this.children = []; this.parent = null; }
  hasAttribute(n) { return Object.prototype.hasOwnProperty.call(this.attrs, n); }
  getAttribute(n) { return this.hasAttribute(n) ? this.attrs[n] : null; }
  setAttribute(n, v) { const old = this.attrs[n]; this.attrs[n] = String(v); notify({ type: 'attributes', target: this, attributeName: n, old }); }
  remove() { if (!this.parent) return; this.parent.children = this.parent.children.filter(c => c !== this); notify({ type: 'childList', target: this.parent, addedNodes: [], removedNodes: [this] }); this.parent = null; }
  appendChild(c) { c.parent = this; this.children.push(c); notify({ type: 'childList', target: this, addedNodes: [c] }); return c; }
  closest(sel) { let n = this; while (n) { if (matches(n, sel)) return n; n = n.parent; } return null; }
  descendants() { const out = []; const walk = n => { for (const c of n.children) { out.push(c); walk(c); } }; walk(this); return out; }
  querySelectorAll(sel) { return this.descendants().filter(n => matches(n, sel)); }
}
function matches(el, sel) {
  return sel.split(',').map(s => s.trim()).some(s => {
    if (s === 'a[href]') return el.tagName === 'A' && el.hasAttribute('href');
    let m = s.match(/^a\[href\*="([^"]+)"\]$/); if (m) return el.tagName === 'A' && (el.getAttribute('href') || '').includes(m[1]);
    if (s === '[data-wa-url]') return el.hasAttribute('data-wa-url');
    throw new Error('unsupported selector ' + s);
  });
}
const observers = [];
const pending = [];
function notify(rec) { if (observers.length) pending.push(rec); }
function flush() { while (pending.length) { const recs = pending.splice(0); for (const o of observers) o.cb(recs); } }
class MutationObserver { constructor(cb) { this.cb = cb; } observe() { observers.push(this); } }

function makeEnv({ search = '', storage = new Map() } = {}) {
  const html = new El('html'); const body = html.appendChild(new El('body'));
  pending.length = 0; observers.length = 0;
  const listeners = {};
  const document = {
    documentElement: html, body, readyState: 'loading',
    addEventListener(t, f, capture) { (listeners[t] ||= []).push({ f, capture: !!capture }); },
    querySelectorAll(sel) { return html.querySelectorAll(sel); },
  };
  const window = {
    location: { search },
    sessionStorage: { getItem: k => storage.has(k) ? storage.get(k) : null, setItem: (k, v) => storage.set(k, String(v)) },
  };
  return {
    window, document, body, storage, listeners, El,
    fire(type, target, capture) { for (const l of (listeners[type] || [])) if (l.capture === capture) l.f({ target }); },
    domReady() { document.readyState = 'interactive'; for (const l of (listeners['DOMContentLoaded'] || [])) l.f({}); flush(); },
  };
}
module.exports = { makeEnv, MutationObserver, flush };