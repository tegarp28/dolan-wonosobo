@props(['label' => null, 'judul', 'deskripsi', 'foto' => null, 'href' => '#'])

<a href="{{ $href }}" class="card card-destinasi h-100 text-decoration-none">
    <x-foto :path="$foto" :alt="$judul" class="card-foto" />
    <div class="card-body">
        <small class="text-muted">{{ $label }}</small>
        <h3 class="h5 mt-1">{{ $judul }}</h3>
        <p class="text-muted mb-0">{{ $deskripsi }}</p>
    </div>
</a>
