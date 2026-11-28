@extends('layouts.app')

@section('title', $event->nama . ' - Dolan Wonosobo')

@section('content')
    @php
        $info = ['Tanggal' => $event->waktu, 'Jam' => $event->jam, 'Lokasi' => $event->lokasi, 'Penyelenggara' => $event->penyelenggara];
    @endphp

    <x-detail :item="$event" :sub="$event->status" :info="$info" :daftar="$event->kegiatan" judul-daftar="Yang bisa dinikmati"
        :peta="$event->lokasi" :kembali="route('events.index')" label-kembali="Event dan Budaya" />

    @if ($lainnya->isNotEmpty())
        <section class="container pb-5">
            <h2 class="mb-4">Event lainnya</h2>
            <div class="row g-4">
                @foreach ($lainnya as $item)
                    <div class="col-md-4">
                        <x-card label="Event" :judul="$item->nama" :deskripsi="\Illuminate\Support\Str::limit($item->deskripsi, 60)" :foto="$item->foto" :href="route('events.show', $item)" />
                    </div>
                @endforeach
            </div>
        </section>
    @endif
@endsection
