const CACHE_PREFIX = 'freepdf-';
const CACHE_NAME = 'freepdf-stirling-v3.1';

self.addEventListener('install', (e) => {
  self.skipWaiting();
});

self.addEventListener('activate', (e) => {
  e.waitUntil(
    caches.keys().then((keys) => {
      return Promise.all(
        keys
          .filter((key) => (key.startsWith(CACHE_PREFIX) || key.startsWith('freepdf')) && key !== CACHE_NAME)
          .map((key) => caches.delete(key))
      );
    }).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (e) => {
  if (e.request.method !== 'GET') return;
  if (e.request.headers && e.request.headers.get('Authorization')) return;
  const url = new URL(e.request.url);
  if (url.origin !== self.location.origin || url.pathname.includes('/api/') || url.pathname.includes('auth') || url.pathname.includes('mp_') || url.pathname.includes('paypal')) {
    return;
  }
  e.respondWith(
    fetch(e.request).catch(() => {
      return caches.match(e.request).then((cached) => {
        return cached || new Response('Offline', { status: 503, statusText: 'Offline' });
      });
    })
  );
});
