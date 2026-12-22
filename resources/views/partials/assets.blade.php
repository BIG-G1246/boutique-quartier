@php($v = fn (string $f) => asset($f) . '?v=' . @filemtime(public_path($f)))
<meta name="theme-color" content="#050f38">
<link rel="manifest" href="{{ asset('manifest.json') }}">
<link rel="icon" href="{{ asset('img/icone-192.png') }}">
<link rel="apple-touch-icon" href="{{ asset('img/icone-192.png') }}">
<link href="{{ $v('css/bootstrap.min.css') }}" rel="stylesheet">
<link href="{{ $v('css/bootstrap-icons.min.css') }}" rel="stylesheet">
<link href="{{ $v('css/palette.css') }}" rel="stylesheet">
<link href="{{ $v('css/app.css') }}" rel="stylesheet">
<script>
    // Avant l'affichage : évite que le menu bouge à chaque page
    document.documentElement.classList.add('js');
    try { if (localStorage.getItem('menu') === 'replie') document.documentElement.classList.add('menu-replie'); } catch (e) {}
</script>
