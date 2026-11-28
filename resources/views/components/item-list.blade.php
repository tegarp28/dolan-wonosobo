@props(['judul', 'deskripsi', 'href', 'foto' => null, 'info' => [], 'warna' => 'hijau'])

<article class="item-list mb-3">
    <x-foto :path="$foto" :alt="$judul" class="item-foto foto-{{ $warna }}" />
    <div class="flex-grow-1">
        <h3 class="h5 mb-1">{{ $judul }}</h3>
        <p class="text-muted mb-1">{{ $deskripsi }}</p>
        <small class="info">{{ implode('  •  ', array_filter($info)) }}</small>
    </div>
    <a href="{{ $href }}" class="btn btn-aksen">Lihat detail</a>
</article>
