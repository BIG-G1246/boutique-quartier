/* Commun à toutes les pages : menu, animations, réseau, ventes hors ligne, installation. */
const fcfa = n => new Intl.NumberFormat('fr-FR').format(n) + ' FCFA';

// Identifiant unique, même sur une adresse http (où crypto.randomUUID n'existe pas)
function nouvelleReference() {
    const o = crypto.getRandomValues(new Uint8Array(16));
    o[6] = (o[6] & 0x0f) | 0x40;
    o[8] = (o[8] & 0x3f) | 0x80;
    const h = [...o].map(b => b.toString(16).padStart(2, '0')).join('');
    return [h.slice(0, 8), h.slice(8, 12), h.slice(12, 16), h.slice(16, 20), h.slice(20)].join('-');
}

// Le serveur répond-il ? {jeton, utilisateur}, {expiree} si la session est finie, {} s'il ne répond pas
async function serveur() {
    const arret = new AbortController();
    const minuterie = setTimeout(() => arret.abort(), 5000);
    try {
        const r = await fetch(BOUTIQUE.jeton, { headers: { Accept: 'application/json' }, cache: 'no-store', signal: arret.signal });
        if (r.status === 401) return { expiree: true };
        return r.ok ? await r.json() : {};
    } catch (e) {
        return {};
    } finally {
        clearTimeout(minuterie);
    }
}

/* Ventes faites sans connexion, gardées sur l'appareil puis envoyées */
const Attente = {
    cle: 'ventes_attente',
    enCours: false,
    toutes() { try { return JSON.parse(localStorage.getItem(this.cle)) || []; } catch (e) { return []; } },
    lire() { return this.toutes().filter(v => v.utilisateur === BOUTIQUE.utilisateur); },
    ecrire(ventes) {
        localStorage.setItem(this.cle, JSON.stringify(ventes));
        this.annoncer();
    },
    ajouter(vente) {
        try {
            this.ecrire([...this.toutes().filter(v => v.reference !== vente.reference), vente]);
            return true;
        } catch (e) {
            alert('Mémoire de l\'appareil indisponible : la vente n\'est PAS enregistrée.');
            return false;
        }
    },
    retirer(reference) { this.ecrire(this.toutes().filter(v => v.reference !== reference)); },
    annoncer() {
        const n = this.lire().length;
        document.documentElement.classList.toggle('ventes-attente', n > 0);
        document.querySelectorAll('.nb-attente').forEach(e => { e.textContent = n; });
        document.dispatchEvent(new Event('attente'));
    },
    async envoyer() {
        if (this.enCours || !BOUTIQUE.utilisateur) return;
        this.enCours = true;
        try {
            const etat = await serveur();
            document.documentElement.classList.toggle('hors-ligne', !etat.jeton && !etat.expiree);
            if (!etat.jeton || etat.utilisateur !== BOUTIQUE.utilisateur) return;
            for (const v of this.lire()) {
                const r = await fetch(BOUTIQUE.ventes, {
                    method: 'POST',
                    headers: { Accept: 'application/json', 'Content-Type': 'application/json', 'X-CSRF-TOKEN': etat.jeton },
                    body: JSON.stringify({ reference: v.reference, type_paiement: v.type_paiement, mode_paiement: v.mode_paiement, client_id: v.client_id, faite_le: v.faite_le, lignes: v.lignes.map(l => ({ produit_id: l.produit_id, quantite: l.quantite })) }),
                });
                if (r.ok) {
                    this.retirer(v.reference);
                } else if (r.status === 422) {
                    // Refusée (stock insuffisant, par exemple) : on la garde et on dit pourquoi
                    const erreur = Object.values((await r.json()).errors || {}).flat().join(' ');
                    this.ecrire(this.toutes().map(x => x.reference === v.reference ? { ...x, erreur } : x));
                } else {
                    return;
                }
            }
        } catch (e) {
            // Coupure pendant l'envoi : on réessaiera, la référence évite les doublons
        } finally {
            this.enCours = false;
        }
    },
};

// Ticket d'une vente pas encore envoyée : même papier, sans numéro
function imprimerProvisoire(v) {
    const cadre = document.createElement('iframe');
    cadre.style.cssText = 'position:fixed;width:0;height:0;border:0';
    document.body.append(cadre);
    const d = cadre.contentDocument;
    const ajouter = (parent, balise, texte, classe) => {
        const e = d.createElement(balise);
        if (texte) e.textContent = texte;
        if (classe) e.className = classe;
        parent.append(e);
        return e;
    };
    const css = d.createElement('link');
    css.rel = 'stylesheet';
    css.href = BOUTIQUE.css;
    const imprimer = () => { cadre.contentWindow.print(); setTimeout(() => cadre.remove(), 60000); };
    css.onload = css.onerror = imprimer;
    const ticket = ajouter(d.body, 'div', '', 'ticket');
    const tete = ajouter(ticket, 'header');
    ajouter(tete, 'h1', BOUTIQUE.nom);
    ajouter(tete, 'p', BOUTIQUE.textes.provisoire);
    ajouter(tete, 'p', new Date(v.faite_le).toLocaleString('fr-FR'));
    if (v.client) ajouter(tete, 'p', v.client);
    const table = ajouter(ticket, 'table');
    v.lignes.forEach(l => {
        const tr = ajouter(table, 'tr');
        ajouter(ajouter(tr, 'td', l.nom), 'small', l.quantite + ' × ' + l.prix);
        ajouter(tr, 'td', new Intl.NumberFormat('fr-FR').format(l.quantite * l.prix));
    });
    const total = ajouter(ticket, 'div', '', 'total');
    ajouter(total, 'span', BOUTIQUE.textes.total);
    ajouter(total, 'span', fcfa(v.total));
    if (v.type_paiement === 'credit') ajouter(ticket, 'p', BOUTIQUE.textes.credit, 'credit');
    d.head.append(css);
}

/* Menu qui se replie, choix gardé en mémoire */
document.getElementById('replier')?.addEventListener('click', () => {
    const replie = document.documentElement.classList.toggle('menu-replie');
    try { if (localStorage.getItem('cookies') !== 'refuse') localStorage.setItem('menu', replie ? 'replie' : 'ouvert'); } catch (e) {}
});

/* Bandeau cookies : « Refuser » empêche de retenir les préférences, jamais la connexion ni les ventes en attente */
(() => {
    const bandeau = document.getElementById('bandeau-cookies');
    if (!bandeau) return;
    let choix = null;
    try { choix = localStorage.getItem('cookies'); } catch (e) {}
    bandeau.hidden = choix !== null;
    bandeau.addEventListener('click', e => {
        const bouton = e.target.closest('[data-cookies]');
        if (!bouton) return;
        try {
            localStorage.setItem('cookies', bouton.dataset.cookies);
            if (bouton.dataset.cookies === 'refuse') localStorage.removeItem('menu');
        } catch (e) {}
        bandeau.hidden = true;
    });
    document.querySelector('[data-cookies-gerer]')?.addEventListener('click', () => { bandeau.hidden = false; });
})();

/* Sur téléphone, les tableaux deviennent des fiches : chaque case reçoit le nom de sa colonne */
document.querySelectorAll('.contenu .table:not([data-colonnes])').forEach(table => {
    const titres = [...table.querySelectorAll('thead th')].map(th => th.textContent.trim());
    table.classList.add('empilable');
    table.querySelectorAll('tbody tr').forEach(tr => [...tr.cells].forEach((td, i) => {
        if (td.colSpan > 1) return;
        const boutons = td.querySelector('.btn');
        if (boutons) td.classList.add('actions');
        else if (titres[i]) td.dataset.label = titres[i];
        else td.classList.add('sans-label');
    }));
});

/* Animations */
const calme = matchMedia('(prefers-reduced-motion: reduce)').matches;
document.querySelectorAll('[data-compte]').forEach(e => {
    const but = Number(e.dataset.compte);
    if (calme || !but) return;
    const format = new Intl.NumberFormat('fr-FR'), debut = performance.now();
    (function avance(t) {
        const p = Math.min(1, Math.max(0, (t - debut) / 800));
        e.textContent = format.format(Math.round(but * (1 - (1 - p) ** 3)));
        if (p < 1) requestAnimationFrame(avance);
    })(debut);
});
if ('IntersectionObserver' in window) {
    const vue = new IntersectionObserver(l => l.forEach(x => { if (x.isIntersecting) { x.target.classList.add('visible'); vue.unobserve(x.target); } }), { rootMargin: '0px 0px -8% 0px' });
    document.querySelectorAll('.apparait').forEach(e => vue.observe(e));
} else {
    document.querySelectorAll('.apparait').forEach(e => e.classList.add('visible'));
}

/* Réseau */
if (BOUTIQUE.utilisateur) {
    Attente.annoncer();
    Attente.envoyer();
    window.addEventListener('online', () => Attente.envoyer());
    window.addEventListener('offline', () => document.documentElement.classList.add('hors-ligne'));
    setInterval(() => { if (Attente.lire().length || document.documentElement.classList.contains('hors-ligne')) Attente.envoyer(); }, 30000);
}

/* Cloche : produits épuisés ou bientôt épuisés, et vraie notification quand il y a du nouveau */
const Cloche = {
    cle: 'alertes_vues',
    alertes: BOUTIQUE.alertes,
    // Sur le PC du Setup, c'est Boutique.exe qui prévient, même si cette page est fermée
    possible: 'Notification' in window && 'serviceWorker' in navigator && isSecureContext && !BOUTIQUE.parWindows,
    afficher() {
        const nouvelle = document.querySelector('.cloche-version') ? 1 : 0;
        const n = this.alertes.length + nouvelle;
        document.querySelectorAll('.cloche-nombre').forEach(e => { e.textContent = n > 99 ? '99+' : n; e.hidden = !n; });
        document.querySelectorAll('.cloche-vide').forEach(e => { e.hidden = n > 0; });
        document.querySelectorAll('.cloche-activer').forEach(e => { e.hidden = !this.possible || Notification.permission !== 'default'; });
        document.querySelectorAll('.cloche-bloquee').forEach(e => { e.hidden = !this.possible || Notification.permission !== 'denied'; });
        document.querySelectorAll('.cloche-liste').forEach(liste => liste.replaceChildren(...this.alertes.map(a => {
            const lien = document.createElement('a'), nom = document.createElement('span'), detail = document.createElement('span');
            lien.className = 'cloche-ligne';
            lien.href = a.adresse;
            nom.textContent = a.nom;
            detail.textContent = a.detail;
            detail.className = 'badge ' + (a.etat === 'epuise' ? 'text-bg-danger' : 'badge-bas');
            lien.append(nom, detail);
            return lien;
        })));
    },
    async prevenir() {
        if (!this.possible || Notification.permission !== 'granted') return;
        let vues = {};
        try { vues = JSON.parse(localStorage.getItem(this.cle)) || {}; } catch (e) {}
        // Nouveau : pas encore signalé, ou bas la dernière fois et maintenant épuisé
        const neuves = this.alertes.filter(a => !vues[a.id] || (vues[a.id] === 'bas' && a.etat === 'epuise'));
        try { localStorage.setItem(this.cle, JSON.stringify(Object.fromEntries(this.alertes.map(a => [a.id, a.etat])))); } catch (e) { return; }
        if (!neuves.length) return;
        const seule = neuves.length === 1;
        const titre = seule ? neuves[0].nom : BOUTIQUE.textes.a_refaire.replace(':n', neuves.length);
        const noms = neuves.slice(0, 5).map(a => a.nom + ' : ' + a.detail).join('\n') + (neuves.length > 5 ? '\n…' : '');
        const sw = await navigator.serviceWorker.ready;
        await sw.showNotification(titre, {
            body: seule ? neuves[0].detail : noms, icon: BOUTIQUE.icone, tag: 'stock', renotify: true,
            data: { adresse: neuves[0].adresse },
        });
    },
    async verifier() {
        try {
            const r = await fetch(BOUTIQUE.surveiller, { headers: { Accept: 'application/json' }, cache: 'no-store' });
            if (!r.ok) return;
            this.alertes = await r.json();
            this.afficher();
            await this.prevenir();
        } catch (e) {
            // Hors ligne : la cloche garde les dernières alertes connues
        }
    },
};
if (BOUTIQUE.surveiller) {
    Cloche.afficher();
    Cloche.prevenir().catch(() => {});
    setInterval(() => Cloche.verifier(), 60000);
    document.querySelectorAll('.cloche-activer').forEach(b => b.addEventListener('click', async () => {
        await Notification.requestPermission();
        Cloche.afficher();
        Cloche.prevenir().catch(() => {});
    }));
}

/* Pages gardées pour le hors ligne. Le navigateur ne l'autorise que sur https ou sur le PC lui-même. */
const effacerPages = () => ('caches' in window ? caches.delete('boutique-pages') : Promise.resolve());
if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register(BOUTIQUE.sw).then(() => navigator.serviceWorker.ready).then(async () => {
        if (!BOUTIQUE.utilisateur) return effacerPages();   // déconnecté : plus aucune page privée sur l'appareil
        const cache = await caches.open('boutique-pages');
        for (const page of BOUTIQUE.pages) {
            if (page === location.href) continue;
            const r = await fetch(page).catch(() => null);
            if (!r || !r.ok || r.redirected) continue;
            await cache.put(page, r.clone());
            // Ses scripts et ses photos aussi : le service worker les garde au passage
            const contenu = new DOMParser().parseFromString(await r.text(), 'text/html');
            const adresses = [...contenu.querySelectorAll('script[src], img[src]')].map(e => new URL(e.getAttribute('src'), page).href);
            for (const adresse of new Set(adresses)) {
                if (!(await caches.match(adresse))) await fetch(adresse).catch(() => {});
            }
        }
    }).catch(() => {});
}
document.querySelectorAll('.deconnexion').forEach(f => f.addEventListener('submit', e => {
    if (Attente.lire().length && !confirm(BOUTIQUE.textes.deconnexion)) { e.preventDefault(); return; }
    effacerPages();
}));

/* Bouton « Installer l'application » */
let invitation = null;
window.addEventListener('beforeinstallprompt', e => {
    e.preventDefault();
    invitation = e;
    document.querySelectorAll('.installer').forEach(b => b.classList.remove('d-none'));
});
document.querySelectorAll('.installer').forEach(b => b.addEventListener('click', () => invitation?.prompt()));
window.addEventListener('appinstalled', () => document.querySelectorAll('.installer').forEach(b => b.classList.add('d-none')));
