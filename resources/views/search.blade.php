@extends('layouts.app')

@section('title', 'Pencarian - Dolan Wonosobo')

@section('content')
    <x-page-header judul="Pencarian" :sub="$q !== '' ? $hasil->count() . ' hasil untuk: ' . $q : 'Ketik nama tempat, kuliner, event, atau budaya'" />

    <section class="container py-4">
        <form action="{{ route('search') }}" method="get" class="d-flex gap-2 mb-4">
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari tempat atau event" aria-label="Cari">
            <button type="submit" class="btn btn-aksen px-4">Cari</button>
        </form>

        @forelse ($hasil as [$item, $url])
            <x-item-list :judul="$item->nama" :deskripsi="$item->deskripsi" :foto="$item->foto" :href="$url" />
        @empty
            @if ($q !== '')
                <p>Tidak ada hasil. Coba kata kunci lain.</p>
            @endif
        @endforelse
    </section>
@endsection
