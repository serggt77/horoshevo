const CACHE_NAME = 'velo-team-v4';
const urlsToCache = [
    '/horoshevo/',
    '/horoshevo/index.html',
    '/horoshevo/kontakti.html',
    '/horoshevo/salamatov_d.html',
    '/horoshevo/sazonov.html',
    '/horoshevo/nashko.html',
    '/horoshevo/salamatov_a.html',
    '/horoshevo/azamat.html',
    '/horoshevo/logo.webp',
    '/horoshevo/scott.jpg',
    '/horoshevo/garmin.webp',
    '/horoshevo/Salamatov_Dmitrii.jpg',
    '/horoshevo/Sazonov_Sergey.jpg',
    '/horoshevo/Nashko.jpg',
    '/horoshevo/Salamatov.jpg',
    '/horoshevo/azamat.jpg'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                console.log('Кэш открыт');
                return cache.addAll(urlsToCache);
            })
            .catch(error => {
                console.error('Ошибка кэширования:', error);
            })
    );
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(cacheNames => {
            return Promise.all(
                cacheNames.map(cacheName => {
                    if (cacheName !== CACHE_NAME) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});

self.addEventListener('fetch', event => {
    event.respondWith(
        caches.match(event.request)
            .then(response => {
                if (response) {
                    return response;
                }
                return fetch(event.request);
            })
    );
});
