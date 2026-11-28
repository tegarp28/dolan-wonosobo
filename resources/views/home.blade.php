@extends('layouts.app')

@section('content')
    <section class="banner" style="background-image: linear-gradient(rgba(0,0,0,.4), rgba(0,0,0,.4)), url('{{ asset('images/banner.jpg') }}')">
        <div class="container text-center">
            <h1>Ayo, dolan nang Wonosobo</h1>
            <p class="lead mb-4">Temukan wisata, kuliner, dan budaya khas negeri di atas awan</p>
            <form action="{{ route('search') }}" method="get" class="d-flex gap-2 mx-auto search">
                <input type="search" name="q" required class="form-control" placeholder="Cari tempat atau event" aria-label="Cari">
                <button class="btn btn-aksen px-4" type="submit">Cari</button>
            </form>
        </div>
    </section>

    <section class="container py-5">
        <h2 class="mb-4">Wisata populer</h2>
        <div class="row g-4">
            @forelse ($wisata as $item)
                <div class="col-md-4">
                    <x-card :label="$item->kecamatan" :judul="$item->nama" :deskripsi="\Illuminate\Support\Str::limit($item->deskripsi, 90)" :foto="$item->foto" :href="route('places.show', $item)" />
                </div>
            @empty
                <p>Belum ada data wisata.</p>
            @endforelse
        </div>
    </section>

    <section class="container pb-5">
        <h2 class="mb-4">Kuliner khas</h2>
        <div class="row g-4">
            @forelse ($kuliner as $item)
                <div class="col-md-4">
                    <a href="{{ route('places.show', $item) }}" class="kuliner d-block h-100 text-decoration-none">
                        <h3 class="h5">{{ $item->nama }}</h3>
                        <p class="mb-0">{{ \Illuminate\Support\Str::limit($item->deskripsi, 90) }}</p>
                    </a>
                </div>
            @empty
                <p>Belum ada data kuliner.</p>
            @endforelse
        </div>
    </section>

    <section class="container pb-5">
        <h2 class="mb-4">Event terdekat</h2>
        @if ($event)
            <a href="{{ route('events.show', $event) }}" class="event d-flex align-items-center gap-4 text-decoration-none text-reset">
                <div class="tanggal text-center">
                    <strong>{{ $event->tanggal_mulai->format('d') }}</strong>
                    <span>{{ $event->tanggal_mulai->locale('id')->translatedFormat('F') }}</span>
                </div>
                <div>
                    <h3 class="h5 mb-1">{{ $event->nama }}</h3>
                    <p class="text-muted mb-0">{{ $event->lokasi }}</p>
                </div>
            </a>
        @else
            <p>Belum ada event yang akan datang.</p>
        @endif
    </section>
@endsection
