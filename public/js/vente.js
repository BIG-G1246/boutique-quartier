/* Page « Nouvelle vente » : on touche les produits, le panier se remplit. */
(() => {
    const formulaire = document.getElementById('vente');
    if (!formulaire) return;

    const $ = id => document.getElementById(id);
    const articles = [...document.querySelectorAll('.article')];
    const parId = new Map(articles.map(a => [a.dataset.id, a]));
    const panier = new Map();   // identifiant du produit -> quantité

    $('reference').value = ancienneReference || nouvelleReference();

    // Ce qui est déjà vendu hors ligne n'est plus disponible, même si le serveur ne le sait pas encore
    const reserve = {};
    Attente.lire().forEach(v => v.lignes.forEach(l => { reserve[l.produit_id] = (reserve[l.produit_id] || 0) + l.quantite; }));
    const stock = a => Math.max(0, Number(a.dataset.stock) - (reserve[a.dataset.id] || 0));
    articles.forEach(a => { a.querySelector('.reste').textContent = stock(a); a.disabled = stock(a) <= 0; });

    function changer(id, quantite) {
        const article = parId.get(String(id));
        if (!article) return;
        quantite = Math.min(Math.max(0, Math.trunc(Number(quantite)) || 0), stock(article));
        quantite ? panier.set(String(id), quantite) : panier.delete(String(id));
        dessiner();
    }

    function creerLigne(id, article) {
        const div = document.createElement('div');
        div.className = 'panier-ligne';
        div.dataset.id = id;
        div.innerHTML = `<strong class="fw-semibold"></strong><span class="fw-semibold text-end sous-total"></span>
            <span class="quantite-bloc"><button type="button" class="moins"><i class="bi bi-dash"></i></button><input type="number" min="1" inputmode="numeric"><button type="button" class="plus"><i class="bi bi-plus"></i></button></span>
            <button type="button" class="btn btn-sm btn-link text-muted enlever"></button>`;
        div.querySelector('strong').textContent = article.dataset.nom;
        div.querySelector('.enlever').textContent = textesVente.retirer;
        div.querySelector('.moins').ariaLabel = textesVente.moins;
        div.querySelector('.plus').ariaLabel = textesVente.plus;
        const champ = div.querySelector('input');
        champ.ariaLabel = textesVente.quantite;
        champ.max = stock(article);
        champ.onchange = () => changer(id, champ.value);
        div.querySelector('.moins').onclick = () => changer(id, panier.get(id) - 1);
        div.querySelector('.plus').onclick = () => changer(id, panier.get(id) + 1);
        div.querySelector('.enlever').onclick = () => changer(id, 0);
        return div;
    }

    function dessiner() {
        const zone = $('lignes');
        zone.querySelectorAll('.panier-ligne').forEach(l => { if (!panier.has(l.dataset.id)) l.remove(); });
        let total = 0, nombre = 0;
        panier.forEach((quantite, id) => {
            const article = parId.get(id);
            let ligne = zone.querySelector(`[data-id="${id}"]`);
            if (!ligne) { ligne = creerLigne(id, article); zone.append(ligne); }
            const montant = quantite * Number(article.dataset.prix);
            ligne.querySelector('input').value = quantite;
            ligne.querySelector('.sous-total').textContent = fcfa(montant);
            ligne.querySelector('.plus').disabled = quantite >= stock(article);
            total += montant;
            nombre += quantite;
        });
        articles.forEach(a => {
            const q = panier.get(a.dataset.id) || 0;
            a.classList.toggle('choisi', q > 0);
            a.querySelector('.compte').textContent = q || '';
        });
        $('vide').classList.toggle('d-none', panier.size > 0);
        $('valider').disabled = panier.size === 0;
        $('total').textContent = fcfa(total);
        $('barre-panier').hidden = panier.size === 0;
        $('barre-nombre').textContent = nombre + ' ' + textesVente.articles;
        $('barre-total').textContent = fcfa(total);
        return total;
    }

    $('rayon').addEventListener('click', e => {
        const a = e.target.closest('.article');
        if (a) changer(a.dataset.id, (panier.get(a.dataset.id) || 0) + 1);
    });

    // Sur téléphone, le raccourci vers le panier s'efface quand le bouton d'enregistrement est visible
    if ('IntersectionObserver' in window) {
        new IntersectionObserver(([x]) => $('barre-panier').classList.toggle('d-none', x.isIntersecting), { rootMargin: '0px 0px -80px 0px' }).observe($('valider'));
    }

    // Recherche et catégories
    const simple = t => t.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
    let categorie = '';
    function filtrer() {
        const mot = simple($('chercher').value.trim());
        let visibles = 0;
        articles.forEach(a => {
            const oui = (!categorie || a.dataset.categorie === categorie) && simple(a.dataset.nom).includes(mot);
            a.hidden = !oui;
            a.classList.toggle('d-none', !oui);
            if (oui) visibles++;
        });
        $('aucun').classList.toggle('d-none', visibles > 0);
    }
    $('chercher').addEventListener('input', filtrer);
    $('chercher').addEventListener('keydown', e => { if (e.key === 'Enter') e.preventDefault(); });
    document.querySelectorAll('.filtre[data-categorie]').forEach(b => b.addEventListener('click', () => {
        document.querySelector('.filtre.active').classList.remove('active');
        b.classList.add('active');
        categorie = b.dataset.categorie;
        filtrer();
    }));

    const type = () => document.querySelector('input[name=type_paiement]:checked').value;
    function majType() {
        $('client_id').required = type() === 'credit';
        $('bloc-mode').classList.toggle('d-none', type() === 'credit');
        $('aide-client').classList.toggle('d-none', type() !== 'credit');
    }
    document.querySelectorAll('input[name=type_paiement]').forEach(r => r.addEventListener('change', majType));

    // Avant d'aller créer un client : on garde la vente en cours
    $('nouveau-client').addEventListener('click', () => {
        const lignes = [...panier].map(([produit_id, quantite]) => ({ produit_id, quantite }));
        try { sessionStorage.setItem('vente_en_cours', JSON.stringify({ lignes, type: type(), mode: $('mode_paiement').value, t: Date.now() })); } catch (e) {}
    });

    // Enregistrement : au serveur s'il répond, sinon sur l'appareil
    let derniere = null;
    formulaire.addEventListener('submit', async e => {
        e.preventDefault();
        if (!panier.size || $('valider').dataset.occupe) return;
        $('valider').dataset.occupe = '1';
        $('valider').disabled = true;

        const etat = await serveur();
        if (etat.jeton) {
            formulaire.querySelector('[name=_token]').value = etat.jeton;
            formulaire.querySelectorAll('.envoi').forEach(c => c.remove());
            let i = 0;
            panier.forEach((quantite, id) => {
                for (const [nom, valeur] of [['produit_id', id], ['quantite', quantite]]) {
                    const champ = document.createElement('input');
                    Object.assign(champ, { type: 'hidden', className: 'envoi', name: `lignes[${i}][${nom}]`, value: valeur });
                    formulaire.append(champ);
                }
                i++;
            });
            formulaire.submit();
            return;
        }

        const client = $('client_id');
        derniere = {
            reference: $('reference').value,
            utilisateur: BOUTIQUE.utilisateur,
            type_paiement: type(),
            mode_paiement: $('mode_paiement').value,
            client_id: client.value || null,
            client: client.value ? client.selectedOptions[0].textContent.trim() : null,
            faite_le: new Date().toISOString(),
            total: dessiner(),
            lignes: [...panier].map(([id, quantite]) => ({ produit_id: Number(id), quantite, nom: parId.get(id).dataset.nom, prix: Number(parId.get(id).dataset.prix) })),
        };
        delete $('valider').dataset.occupe;
        $('valider').disabled = false;
        if (!Attente.ajouter(derniere)) return;
        if (etat.expiree) { location.href = BOUTIQUE.connexion; return; }
        new bootstrap.Modal('#fenetre-attente').show();
    });
    $('ticket-provisoire').addEventListener('click', () => imprimerProvisoire(derniere));
    $('autre-vente').addEventListener('click', () => location.reload());
    // Retour arrière du navigateur : la page revient avec son ancien état
    window.addEventListener('pageshow', e => { if (e.persisted) location.reload(); });

    // Reprise : après une erreur du serveur, ou au retour de « Nouveau client »
    let gardee = null;
    try {
        gardee = JSON.parse(sessionStorage.getItem('vente_en_cours'));
        sessionStorage.removeItem('vente_en_cours');
    } catch (e) {}
    if (anciennes.length) {
        anciennes.forEach(l => changer(l.produit_id, l.quantite));
    } else if (gardee && Array.isArray(gardee.lignes) && Date.now() - gardee.t < 600000) {
        gardee.lignes.forEach(l => changer(l.produit_id, l.quantite));
        if (gardee.mode) $('mode_paiement').value = gardee.mode;
        if ($(gardee.type)) $(gardee.type).checked = true;
    }
    majType();
    dessiner();
})();
