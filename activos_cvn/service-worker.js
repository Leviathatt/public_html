const CACHE_NAME = 'activos-cvn-cache-v1';
const urlsToCache = [
  '/',
  'index.php',
  'index.php?page=dashboard',
  'css/sb-admin-2.min.css',
  'css/style.css',
  'vendor/fontawesome-free/css/all.min.css',
  'vendor/jquery/jquery.min.js',
  'vendor/bootstrap/js/bootstrap.bundle.min.js',
  'js/sb-admin-2.min.js',
  'js/app.js'
];

self.addEventListener('install', function(event) {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(function(cache) {
        console.log('Opened cache');
        return cache.addAll(urlsToCache);
      })
  );
});

self.addEventListener('fetch', function(event) {
  event.respondWith(
    caches.match(event.request)
      .then(function(response) {
        if (response) {
          return response; // Si está en caché, lo devuelve
        }
        return fetch(event.request); // Si no, lo busca en la red
      }
    )
  );
});