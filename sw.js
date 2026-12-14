const CACHE_NAME = "roca-shell-v10";
const APP_BASE = new URL("./", self.location.href);
const OFFLINE_URL = new URL("offline.html", APP_BASE).href;
const PRECACHE_URLS = [
    OFFLINE_URL,
    new URL("manifest.webmanifest", APP_BASE).href,
    new URL("src/assets/icons/novoicon-180.png", APP_BASE).href,
    new URL("src/assets/icons/novoicon-192.png", APP_BASE).href,
    new URL("src/assets/icons/novoicon-512.png", APP_BASE).href,
    new URL("src/styles/app.css?v=pagination-1", APP_BASE).href,
];

self.addEventListener("install", (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener("activate", (event) => {
    event.waitUntil(
        caches.keys()
            .then((cacheNames) => Promise.all(
                cacheNames
                    .filter((cacheName) => cacheName.startsWith("roca-shell-") && cacheName !== CACHE_NAME)
                    .map((cacheName) => caches.delete(cacheName))
            ))
            .then(() => self.clients.claim())
    );
});

self.addEventListener("fetch", (event) => {
    const request = event.request;
    const requestUrl = new URL(request.url);

    if (request.method !== "GET" || requestUrl.origin !== self.location.origin) {
        return;
    }

    if (request.mode === "navigate") {
        event.respondWith(
            fetch(request).catch(async () => {
                const offlinePage = await caches.match(OFFLINE_URL);
                return offlinePage || new Response("Você está sem conexão.", {
                    status: 503,
                    headers: { "Content-Type": "text/plain; charset=utf-8" },
                });
            })
        );
        return;
    }

    event.respondWith(
        caches.match(request).then((cachedResponse) => cachedResponse || fetch(request))
    );
});