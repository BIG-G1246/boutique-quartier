/* Service worker : un petit programme que le navigateur garde sur l'appareil.
   - fichiers (styles, scripts, images) : pris sur l'appareil, puis sur le réseau
   - pages : toujours le réseau d'abord ; la copie gardée sert seulement si le serveur ne répond pas */
const FICHIERS = 'boutique-fichiers-3';
const PAGES = 'boutique-pages';

self.addEventListener('install', e => {
    e.waitUntil(caches.open(FICHIERS).then(c => c.addAll(['hors-ligne.html', 'css/palette.css', 'css/ticket.css', 'css/fonts/onest-latin-wght-normal.woff2', 'img/marque.png'])));
    self.skipWaiting();
});

self.addEventListener('activate', e => {
    e.waitUntil(caches.keys()
        .then(noms => Promise.all(noms.filter(n => n.startsWith('boutique-') && n !== FICHIERS && n !== PAGES).map(n => caches.delete(n))))
        .then(() => self.clients.claim()));
});

// Toucher une notification ramène à la boutique, sur la page concernée
self.addEventListener('notificationclick', e => {
    e.notification.close();
    const adresse = e.notification.data?.adresse || self.registration.scope;
    e.waitUntil(self.clients.matchAll({ type: 'window' }).then(async pages => {
        const page = pages.find(p => 'navigate' in p);
        if (!page) return self.clients.openWindow(adresse);
        await page.focus();
        return page.navigate(adresse);
    }).catch(() => self.clients.openWindow(adresse)));
});

self.addEventListener('fetch', e => {
    const requete = e.request;
    const url = new URL(requete.url);
    if (requete.method !== 'GET' || url.origin !== location.origin) return;

    if (requete.mode === 'navigate') {
        e.respondWith(fetch(requete).then(reponse => {
            // Pages de l'application seulement : pas la connexion, ni une page où l'on a été renvoyé
            if (reponse.ok && !reponse.redirected && !/\/(connexion|langue)/.test(url.pathname)) {
                const copie = reponse.clone();
                e.waitUntil(caches.open(PAGES).then(c => c.put(requete.url, copie)));
            }
            return reponse;
        }).catch(async () => (await caches.match(requete.url)) || Response.redirect(new URL('hors-ligne.html', self.registration.scope))));
        return;
    }

    if (/\.(css|js|woff2?|png|jpe?g|webp|ico)$/.test(url.pathname) && !url.pathname.endsWith('/sw.js')) {
        e.respondWith(caches.match(requete).then(gardee => gardee || fetch(requete).then(reponse => {
            if (reponse.ok) {
                const copie = reponse.clone();
                e.waitUntil(caches.open(FICHIERS).then(c => c.put(requete, copie)));
            }
            return reponse;
        })));
    }
});
