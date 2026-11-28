@extends('layouts.app')

@section('title', $judul . ' - Dolan Wonosobo')

@section('content')
    <x-page-header :judul="$judul" :sub="$sub" />

    <section class="container py-4">
        <x-filter-bar :route="'places.' . $kategori" :pilihan="$pilihan->combine($pilihan)" :filter="$filter" :q="$q" :placeholder="'Cari ' . $kategori" />

        @forelse ($items as $item)
            @php
                $info = $kategori === 'wisata'
                    ? [$item->kecamatan, $item->harga ? 'Tiket ' . $item->harga : null, $item->jam_buka]
                    : [$item->nama_usaha, $item->harga];
            @endphp
            <x-item-list :judul="$item->nama" :deskripsi="$item->deskripsi" :foto="$item->foto" :info="$info"
                :href="route('places.show', $item)" :warna="$kategori === 'wisata' ? 'hijau' : 'oranye'" />
        @empty
            <p>Tidak ada data yang cocok. Coba kata kunci lain.</p>
        @endforelse

        {{ $items->links('pagination::bootstrap-5') }}
    </section>
@endsection
