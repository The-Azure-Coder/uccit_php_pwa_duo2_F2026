"use strict";

const CACHE_NAME = "ucc-portal-static-v2";
const OFFLINE_URL = "/offline.html";
const STATIC_FILES = [
    OFFLINE_URL,
    "/images/logo.png",
    "/images/pwa-192.png",
    "/images/pwa-512.png",
    "/manifest.json",
];

self.addEventListener("install", (event) => {
    event.waitUntil(caches.open(CACHE_NAME).then((cache) => cache.addAll(STATIC_FILES)));
});

self.addEventListener("activate", (event) => {
    event.waitUntil((async () => {
        const names = await caches.keys();
        await Promise.all(names.filter((name) =>
            name.startsWith("ucc-portal-static-") && name !== CACHE_NAME
        ).map((name) => caches.delete(name)));
        await self.clients.claim();
    })());
});

self.addEventListener("fetch", (event) => {
    const request = event.request;
    const url = new URL(request.url);

    if (request.method !== "GET" || url.origin !== self.location.origin) {
        return;
    }

    if (request.mode === "navigate") {
        event.respondWith(fetch(request).catch(async () => {
            const cache = await caches.open(CACHE_NAME);
            return cache.match(OFFLINE_URL);
        }));
        return;
    }

    // Cache only public, versioned build assets and fixed portal images.
    if (url.pathname.startsWith("/build/assets/") || STATIC_FILES.includes(url.pathname)) {
        event.respondWith((async () => {
            const cache = await caches.open(CACHE_NAME);
            const cached = await cache.match(request);
            if (cached) return cached;
            const response = await fetch(request);
            if (response.ok) await cache.put(request, response.clone());
            return response;
        })());
    }
});
