const CACHE_NAME = 'treino-app-cache-v1';
const urlsToCache = [
    '/public/',
    '/public/index.php',
    '/public/aluno_dashboard.php',
    '/public/styles.css', // Se você tiver um arquivo de estilo
    'https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css',
    'https://unpkg.com/lucide@0.307.0'
];

self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => {
                console.log('Cache aberto');
                return cache.addAll(urlsToCache);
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