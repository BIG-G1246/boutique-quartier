@if (is_file(public_path('img/accueil/' . $fichier)))
    <img src="{{ asset('img/accueil/' . $fichier) }}" alt="{{ $alt }}" class="photo-accueil">
@else
    <div class="photo-accueil photo-vide"><i class="bi {{ $icone }}"></i></div>
@endif