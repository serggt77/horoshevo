const CACHE_NAME = 'velo-team-cache-v1';
const urlsToCache = [
  '/',
  '/index.html',
  '/styles.css', // Если у вас есть отдельный файл со стилями
  '/app.js',     // Если у вас есть отдельный файл со скриптами
  // Добавьте сюда все важные файлы: страницы игроков, картинки и т.д.
  '/salamatov_d.html',
  '/sazonov.html',
  // ... и так далее
];

self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(urlsToCache))
  );
});

self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => response || fetch(event.request))
  );
});