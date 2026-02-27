

const CACHE_NAME = 'gbv-app-v3';
const ASSETS_TO_CACHE = [
    './',
    './index.php',
    './report.php',
    './track_report.php',
    './resources.php',
    './css/style.css',
    './js/app.js',
    './js/lang.js',
    './js/voice-logic.js',
    './js/tts-logic.js',
    './manifest.json',
    'https://cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css'
];


self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => {

                return cache.addAll(ASSETS_TO_CACHE);
            })
    );
});


self.addEventListener('fetch', (event) => {

    if (event.request.mode === 'navigate') {
        event.respondWith(
            fetch(event.request)
                .catch(() => {
                    return caches.match(event.request)
                        .then(response => {
                            if (response) return response;

                            return caches.match('./index.php');
                        });
                })
        );
    } else {

        event.respondWith(
            caches.match(event.request)
                .then((response) => {
                    const fetchPromise = fetch(event.request).then(
                        (networkResponse) => {

                            if (event.request.method === 'GET' && !event.request.url.includes('submit_report.php')) {
                                caches.open(CACHE_NAME).then((cache) => {
                                    cache.put(event.request, networkResponse.clone());
                                });
                            }
                            return networkResponse;
                        }
                    );
                    return response || fetchPromise;
                })
        );
    }
});


self.addEventListener('activate', (event) => {
    const cacheWhitelist = [CACHE_NAME];
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (cacheWhitelist.indexOf(cacheName) === -1) {
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
});
