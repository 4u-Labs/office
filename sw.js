/**
 * OfficeClone Suite Hub — Service Worker para Suporte a PWA & Instalação
 */

const CACHE_PREFIX = 'officeclone-pwa-';
const CACHE_NAME = 'officeclone-pwa-v2.1.0';
const ASSETS = [
    './',
    './index.php',
    './js/office-cloud.js',
    './manifest.json',
    './favicon.svg',
    './favicon-32x32.png',
    './favicon-16x16.png',
    './icon-192.png',
    './icon-512.png',
    './apple-touch-icon.png',
    './banner-officeclone-pt.webp',
    './banner-officeclone-en.webp'
];

self.addEventListener('install', (event) => {
    self.skipWaiting();
    event.waitUntil(
        caches.open(CACHE_NAME).then((cache) => {
            return cache.addAll(ASSETS).catch((err) => {
                console.warn('[SW] Cache parcial de ativos:', err);
            });
        })
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => {
            return Promise.all(
                keys.filter((key) => key.startsWith(CACHE_PREFIX) && key !== CACHE_NAME)
                    .map((key) => caches.delete(key))
            );
        }).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    if (event.request.method !== 'GET') return;
    if (event.request.headers && event.request.headers.get('Authorization')) return;

    const url = new URL(event.request.url);

    // Não intercepta chamadas externas (Google, CDNs, fontes) nem APIs dinâmicas/autenticação/pagamentos
    if (
        url.origin !== self.location.origin ||
        url.pathname.includes('/api/') ||
        url.pathname.includes('auth') ||
        url.pathname.includes('mp_') ||
        url.pathname.includes('paypal')
    ) {
        return;
    }

    // Navegações e HTML: Network First com fallback seguro de Cache
    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request).catch(async () => {
                const cached = await caches.match(event.request);
                if (cached) return cached;
                const fallback = await caches.match('./index.php');
                if (fallback) return fallback;
                return new Response('Offline', { status: 503, statusText: 'Offline' });
            })
        );
        return;
    }

    // Ativos estáticos locais: Cache First com fallback seguro
    event.respondWith(
        caches.match(event.request).then((cachedResponse) => {
            if (cachedResponse) return cachedResponse;
            return fetch(event.request).then((networkResponse) => {
                if (networkResponse && networkResponse.status === 200) {
                    const cc = (networkResponse.headers.get('Cache-Control') || '').toLowerCase();
                    if (!cc.includes('no-store') && !cc.includes('private')) {
                        const clone = networkResponse.clone();
                        caches.open(CACHE_NAME).then((cache) => cache.put(event.request, clone));
                    }
                }
                return networkResponse;
            });
        }).catch(() => {
            return new Response('', { status: 408, statusText: 'Network request failed' });
        })
    );
});
