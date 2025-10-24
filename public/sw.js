const CACHE_NAME = 'dinoku-v5';
const localResources = [
    '/',
    '/login',
    '/images/Logo2.png',
    '/images/beruang.png',
    '/images/dino-error.png',
    '/images/dino-warning.png',
    '/images/dino-loading.gif',
    '/images/icons/icon-512x512.png',
    '/js/pwa.js'
];

const cdnResources = [
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css',
    'https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css',
    'https://fonts.googleapis.com/css2?family=Comic+Neue:wght@700&display=swap',
    'https://cdn.jsdelivr.net/npm/sweetalert2@11'
];

// Install Service Worker
self.addEventListener('install', (event) => {
    event.waitUntil(
        Promise.all([
            // Cache local resources
            caches.open(CACHE_NAME).then((cache) => {
                console.log('Caching local resources');
                return cache.addAll(localResources);
            }),
            // Cache CDN resources separately
            caches.open(CACHE_NAME + '-cdn').then((cache) => {
                console.log('Caching CDN resources');
                return Promise.all(
                    cdnResources.map(url => {
                        return fetch(url)
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('Network response was not ok');
                                }
                                return cache.put(url, response);
                            })
                            .catch(error => {
                                console.warn('Failed to cache:', url, error);
                            });
                    })
                );
            })
        ]).catch(error => {
            console.error('Cache error:', error);
        })
    );
});

// Activate Service Worker
self.addEventListener('activate', (event) => {
    const cacheWhitelist = [CACHE_NAME, CACHE_NAME + '-cdn'];
    event.waitUntil(
        caches.keys().then((cacheNames) => {
            return Promise.all(
                cacheNames.map((cacheName) => {
                    if (!cacheWhitelist.includes(cacheName)) {
                        console.log('Deleting old cache:', cacheName);
                        return caches.delete(cacheName);
                    }
                })
            );
        })
    );
    // Claim clients immediately
    event.waitUntil(clients.claim());
});

// Fetch Event Handler
self.addEventListener('fetch', (event) => {
    // Check if request is for an image
    const isImage = event.request.destination === 'image';
    const isCDN = cdnResources.some(url => event.request.url.includes(url));

    if (isImage || event.request.url.includes('/images/')) {
        // Cache First strategy for images
        event.respondWith(
            caches.match(event.request)
                .then(response => {
                    return response || fetch(event.request)
                        .then(fetchResponse => {
                            return caches.open(CACHE_NAME)
                                .then(cache => {
                                    cache.put(event.request, fetchResponse.clone());
                                    return fetchResponse;
                                });
                        })
                        .catch(() => {
                            // Return a fallback image or null
                            console.log('Failed to fetch image:', event.request.url);
                            return null;
                        });
                })
        );
    } else if (isCDN) {
        // Cache First strategy for CDN resources
        event.respondWith(
            caches.match(event.request)
                .then(response => {
                    return response || fetch(event.request)
                        .then(fetchResponse => {
                            return caches.open(CACHE_NAME + '-cdn')
                                .then(cache => {
                                    cache.put(event.request, fetchResponse.clone());
                                    return fetchResponse;
                                });
                        });
                })
        );
    } else {
        // Network First strategy for other resources
        event.respondWith(
            fetch(event.request)
                .catch(() => {
                    return caches.match(event.request)
                        .then(response => {
                            if (response) {
                                return response;
                            }
                            // Return the offline page for navigation requests
                            if (event.request.mode === 'navigate') {
                                return caches.match('/');
                            }
                            return new Response('You are offline');
                        });
                })
        );
    }
});
