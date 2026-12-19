<script src="<?php echo e(asset('js/bootstrap.bundle.min.js')); ?>"></script>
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
    const m = textes[<?php echo json_encode(app()->getLocale(), 15, 512) ?>] || textes.fr;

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
</script><?php /**PATH C:\dev\boutique\resources\views/partials/scripts.blade.php ENDPATH**/ ?>