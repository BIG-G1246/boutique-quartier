{{-- Page simple, sans base de données ni mise en page commune : elle doit s'afficher même quand tout le reste est en panne --}}
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $titre }}</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #050f38; color: #fff; font: 18px/1.6 system-ui, "Segoe UI", sans-serif; }
        main { max-width: 34rem; padding: 2rem; }
        h1 { font-size: 2rem; line-height: 1.2; }
        a { display: inline-block; margin-top: 1rem; padding: .7rem 1.3rem; border-radius: 10px; background: #1b9bff; color: #050f38; font-weight: 600; text-decoration: none; }
    </style>
</head>
<body>
<main>
    <h1>{{ $titre }}</h1>
    @foreach ($textes as $texte) <p>{{ $texte }}</p> @endforeach
    <a href="">Réessayer</a>
</main>
</body>
</html>
