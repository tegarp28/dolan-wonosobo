@props(['item', 'sub' => null, 'info' => [], 'daftar' => null, 'judulDaftar' => '', 'peta' => null, 'kembali', 'labelKembali'])

@php
    $galeri = array_filter(
        array_map(fn ($i) => "images/{$item->slug}-{$i}.jpg", range(1, 4)),
        fn ($path) => file_exists(public_path($path))
    );
    $chips = array_filter(array_map('trim', explode(',', (string) $daftar)));
@endphp

<div class="container py-4">
    <a href="{{ $kembali }}" class="info d-inline-block mb-3">&larr; Kembali ke {{ $labelKembali }}</a>

    <x-foto :path="$item->foto" :alt="$item->nama" class="detail-foto" />

    @if ($galeri)
        <div class="row g-3 mt-1">
            @foreach ($galeri as $path)
                <div class="col-6 col-md-3">
                    <x-foto :path="$path" :alt="$item->nama" class="galeri-foto" />
                </div>
            @endforeach
        </div>
    @endif

    <div class="row g-4 py-4">
        <div class="col-lg-8">
            <h1 class="judul-detail">{{ $item->nama }}</h1>
            <p class="info">{{ $sub }}</p>
            <h2 class="h4 mt-4">Deskripsi</h2>
            <p class="deskripsi">{{ $item->deskripsi }}</p>

            @if ($chips)
                <h2 class="h4 mt-4">{{ $judulDaftar }}</h2>
                <div class="d-flex flex-wrap gap-2">
                    @foreach ($chips as $chip)
                        <span class="chip">{{ $chip }}</span>
                    @endforeach
                </div>
            @endif

            {{ $slot }}
        </div>

        <div class="col-lg-4">
            <aside class="kartu-info">
                <h2 class="h4">Informasi</h2>
                @foreach (array_filter($info) as $label => $nilai)
                    <small class="text-muted">{{ $label }}</small>
                    <p>{{ $nilai }}</p>
                @endforeach

                @if ($peta)
                    <a class="btn btn-aksen w-100" target="_blank" rel="noopener"
                        href="https://www.google.com/maps/search/?api=1&query={{ urlencode($peta) }}">Petunjuk arah</a>
                @endif
            </aside>
        </div>
    </div>
</div>
