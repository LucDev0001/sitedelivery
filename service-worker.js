self.addEventListener("install", function (event) {
  event.waitUntil(
    caches.open("fomeburguer-cache").then(function (cache) {
      return cache.addAll([
        "/",
        "/assets/css/index_cliente.css",
        "/assets/js/index_cliente.js",
        "/imagens/LogoLoja.jpg",
      ]);
    })
  );
});

self.addEventListener("fetch", function (event) {
  event.respondWith(
    caches.match(event.request).then(function (response) {
      return response || fetch(event.request);
    })
  );
});
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open('fomeburguer-v1').then(cache => {
      return cache.addAll([
        '/',
        '/index.php',
        '/assets/css/index_cliente.css',
        '/assets/js/script.js',
        '/imagens/icon-192.png',
        '/imagens/icon-512.png'
      ]);
    })
  );
});

self.addEventListener('fetch', event => {
  event.respondWith(
    caches.match(event.request)
      .then(response => response || fetch(event.request))
  );
});
