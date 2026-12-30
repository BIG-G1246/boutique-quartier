@php($v = fn (string $f) => asset($f) . '?v=' . @filemtime(public_path($f)))
<script src="{{ $v('js/bootstrap.bundle.min.js') }}"></script>
@php($boutique = [
    'jeton'       => route('jeton'),
    'ventes'      => route('ventes.store'),
    'connexion'   => route('login'),
    'sw'          => asset('sw.js'),
    'pages'       => auth()->check() ? [route('ventes.create'), route('ventes.attente'), route('produits.index'), route('clients.index')] : [],
    'utilisateur' => auth()->id(),
    'css'         => asset('css/ticket.css'),
    'nom'         => config('app.name'),
    'alertes'     => auth()->check() ? \App\Services\Alertes::pour(auth()->user()) : [],
    'surveiller'  => auth()->check() ? \App\Services\Alertes::adresse(auth()->user()) : null,
    'parWindows'  => \App\Services\Alertes::surPc(request()),
    'icone'       => asset('img/icone-192.png'),
    'textes'      => [
        'a_refaire'   => __(':n produits à refaire'),
        'deconnexion' => __("Des ventes ne sont pas encore envoyées. Elles restent sur cet appareil et partiront à votre prochaine connexion. Se déconnecter ?"),
        'provisoire'  => __('Ticket provisoire'),
        'total'       => __('Total'),
        'credit'      => __('À crédit'),
    ],
])
<script>
window.BOUTIQUE = @json($boutique);
</script>
<script src="{{ $v('js/app.js') }}"></script>
@if (request()->routeIs('ventes.create')) <script src="{{ $v('js/vente.js') }}"></script> @endif
<script>
// Tout formulaire avec data-confirm demande une confirmation avant l'envoi
document.addEventListener('submit', function (e) {
    const message = e.target.dataset ? e.target.dataset.confirm : null;
    if (message && !window.confirm(message)) e.preventDefault();
});

// Messages de validation du navigateur dans la langue choisie
(function () {
    const textes = {
        fr: {
            valueMissing: 'Veuillez renseigner ce champ.', selectMissing: 'Veuillez choisir une option.',
            typeMismatch: 'Veuillez saisir une valeur valide.', rangeUnderflow: 'La valeur est trop petite.',
            rangeOverflow: 'La valeur est trop grande.', stepMismatch: 'Veuillez saisir un nombre entier.',
            patternMismatch: 'Le format est invalide.',
        },
        ln: {
            valueMissing: 'Esengeli kotya yango awa.', selectMissing: 'Pona moko.',
            typeMismatch: 'Makambo oyo otye ezali malamu te.', rangeUnderflow: 'Motango ezali moke mingi.',
            rangeOverflow: 'Motango ezali monene mingi.', stepMismatch: 'Tya motango mobimba.',
            patternMismatch: 'Lolenge ya makambo ezali malamu te.',
        },
    };
    const m = textes[@json(app()->getLocale())] || textes.fr;

    document.addEventListener('invalid', function (e) {
        const champ = e.target;
        champ.setCustomValidity('');
        if (champ.validity.valueMissing) {
            champ.setCustomValidity(champ.tagName === 'SELECT' ? m.selectMissing : m.valueMissing);
        } else {
            for (const cle of ['typeMismatch', 'rangeUnderflow', 'rangeOverflow', 'stepMismatch', 'patternMismatch']) {
                if (champ.validity[cle]) { champ.setCustomValidity(m[cle]); break; }
            }
        }
    }, true);
    document.addEventListener('input', function (e) {
        if (e.target.setCustomValidity) e.target.setCustomValidity('');
    });
})();
</script>