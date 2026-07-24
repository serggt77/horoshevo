const CACHE_NAME = 'velo-team-v4';
const urlsToCache = [
    '/',
    '/index.html',
    '/kontakti.html',
    '/salamatov_d.html',
    '/sazonov.html',
    '/nashko.html',
    '/salamatov_a.html',
    '/azamat.html',
    '/logo.webp',
    '/scott.jpg',
    '/garmin.webp',
    '/Salamatov_Dmitrii.jpg',
    '/Sazonov_Sergey.jpg',
    '/Nashko.jpg',
    '/Salamatov.jpg',
    '/azamat.jpg'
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
