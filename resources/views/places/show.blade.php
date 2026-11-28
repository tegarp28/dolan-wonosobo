@extends('layouts.app')

@section('title', $place->nama . ' - Dolan Wonosobo')

@section('content')
    @php
        $wisata = $place->category->slug === 'wisata';
        $info = $wisata
            ? ['Harga tiket' => $place->harga, 'Jam buka' => $place->jam_buka, 'Kecamatan' => $place->kecamatan]
            : ['Nama warung atau toko' => $place->nama_usaha, 'Kisaran harga' => $place->harga, 'Jam buka' => $place->jam_buka, 'Alamat' => $place->alamat];
        $peta = ($wisata ? $place->nama : ($place->nama_usaha ?? $place->nama)) . ' Wonosobo';
    @endphp

    <x-detail :item="$place" :sub="$place->alamat ?? $place->category->nama . ' Wonosobo'" :info="$info"
        :daftar="$place->fasilitas" :judul-daftar="$wisata ? 'Fasilitas' : 'Teman makan'" :peta="$peta"
        :kembali="route('places.' . $place->category->slug)" :label-kembali="$place->category->nama" />

    @if ($lainnya->isNotEmpty())
        <section class="container pb-5">
            <h2 class="mb-4">{{ $place->category->nama }} lainnya</h2>
            <div class="row g-4">
                @foreach ($lainnya as $item)
                    <div class="col-md-4">
                        <x-card :label="$item->kecamatan ?? $item->jenis" :judul="$item->nama" :deskripsi="$item->deskripsi" :foto="$item->foto" :href="route('places.show', $item)" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
