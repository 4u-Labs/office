import test from 'node:test';
import assert from 'node:assert/strict';
import fs from 'node:fs';
import path from 'node:path';
import vm from 'node:vm';

const OFFICE_ROOT = path.resolve('/home/fabiano/public_html/app/office');

test('OfficeCloud.save separates create (forceNew/empty id) from update and throws on network failure', async () => {
  const code = fs.readFileSync(path.join(OFFICE_ROOT, 'js/office-cloud.js'), 'utf8');
  const calls = [];
  const storage = new Map();
  const sandbox = {
    window: {},
    location: { href: 'http://localhost:8000/app/office/' },
    localStorage: {
      getItem: (k) => storage.get(k) ?? null,
      setItem: (k, v) => storage.set(k, String(v)),
      removeItem: (k) => storage.delete(k)
    },
    fetch: async (url, opts) => {
      calls.push({ url, body: JSON.parse(opts.body) });
      const payload = url.includes('action=create')
        ? { success: true, doc: { id: 'doc_new_2', title: 'Copia', app_type: 'word' } }
        : { success: true, doc: { id: 'doc_orig_1', title: 'Orig', app_type: 'word' } };
      return {
        ok: true,
        status: 200,
        json: async () => payload,
        text: async () => JSON.stringify(payload)
      };
    },
    URL,
    console
  };
  sandbox.window = sandbox;
  vm.runInNewContext(code, sandbox);

  const cloud = sandbox.window.OfficeCloud;
  cloud.currentDocId = 'doc_orig_1';

  // forceNew must call action=create and NOT overwrite doc_orig_1
  const resNew = await cloud.save('word', { id: '', forceNew: true, title: 'Copia', payload: { html: '<p>2</p>' } });
  assert.equal(calls[0].url.includes('action=create'), true);
  assert.equal(resNew.doc.id, 'doc_new_2');

  // update must call action=update
  await cloud.save('word', { id: 'doc_orig_1', title: 'Orig', payload: { html: '<p>1</p>' } });
  assert.equal(calls[1].url.includes('action=update'), true);

  // Network error must reject without faking success
  sandbox.fetch = async () => { throw new Error('Network down'); };
  await assert.rejects(() => cloud.save('word', { title: 'Fail', payload: {} }), /Network down/);
});

test('All 4 Service Workers only delete own cache prefix and bypass /api/ & auth', async () => {
  const swSpecs = [
    { file: 'sw.js', prefix: 'officeclone-pwa-', foreign: 'comparai-v99' },
    { file: 'keepai/sw.js', prefix: 'keepai-', foreign: 'officeclone-pwa-v2.1.0' },
    { file: 'freepdf/sw.js', prefix: 'freepdf-', foreign: 'officeclone-pwa-v2.1.0' },
    { file: 'project/service-worker.js', prefix: 'projectclone-', foreign: 'comparai-v99' },
  ];

  for (const spec of swSpecs) {
    const code = fs.readFileSync(path.join(OFFICE_ROOT, spec.file), 'utf8');
    const listeners = {};
    const deletedCaches = [];
    const existingCaches = [spec.prefix + 'old-v0', spec.foreign, 'other-app-v1'];

    const sandbox = {
      self: {
        location: { origin: 'https://4u.ia.br' },
        addEventListener: (ev, fn) => { listeners[ev] = fn; },
        skipWaiting: () => Promise.resolve(),
        clients: { claim: () => Promise.resolve() }
      },
      caches: {
        keys: async () => existingCaches,
        delete: async (k) => { deletedCaches.push(k); return true; },
        open: async () => ({ addAll: async () => {}, put: async () => {}, match: async () => null }),
        match: async () => null
      },
      fetch: async () => ({ status: 200, clone: () => ({}), headers: { get: () => '' } }),
      URL,
      Promise,
      URL,
    console
    };
    vm.runInNewContext(code, sandbox);

    let waitPromise;
    listeners.activate({ waitUntil: (p) => { waitPromise = p; } });
    await waitPromise;

    assert.equal(deletedCaches.includes(spec.prefix + 'old-v0'), true, `${spec.file} should delete own old cache`);
    assert.equal(deletedCaches.includes(spec.foreign), false, `${spec.file} must NOT delete foreign cache ${spec.foreign}`);
    assert.equal(deletedCaches.includes('other-app-v1'), false, `${spec.file} must NOT delete other-app-v1`);

    // Verify fetch handler does not intercept /api/ or auth
    let responded = false;
    listeners.fetch({
      request: {
        method: 'GET',
        url: 'https://4u.ia.br/app/office/api/auth.php',
        headers: { get: () => '' }
      },
      respondWith: () => { responded = true; }
    });
    assert.equal(responded, false, `${spec.file} must bypass /api/auth.php`);
  }
});
