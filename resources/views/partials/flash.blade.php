@if (session('succes'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm">
        {{ session('succes') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif
@if (session('erreur'))
    <div class="alert alert-danger alert-dismissible fade show shadow-sm">
        {{ session('erreur') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif