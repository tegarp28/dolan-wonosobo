@extends('layouts.app')

@section('title', $culture->nama . ' - Dolan Wonosobo')

@section('content')
    @php
        $info = ['Jenis' => $culture->jenis, 'Waktu pementasan' => $culture->waktu_pementasan];
    @endphp

    <x-detail :item="$culture" :sub="$culture->jenis" :info="$info" :kembali="route('events.index')" label-kembali="Event dan Budaya">
        @if ($culture->sejarah)
            <h2 class="h4 mt-4">Sejarah dan asal-usul</h2>
            <p class="deskripsi">{{ $culture->sejarah }}</p>
        @endif
    </x-detail>

    @if ($lainnya->isNotEmpty())
        <section class="container pb-5">
            <h2 class="mb-4">Budaya lainnya</h2>
            <div class="row g-4">
                @foreach ($lainnya as $item)
                    <div class="col-md-4">
                        <x-card :label="$item->jenis" :judul="$item->nama" :deskripsi="\Illuminate\Support\Str::limit($item->deskripsi, 60)" :foto="$item->foto" :href="route('cultures.show', $item)" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
