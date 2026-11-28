@extends('layouts.app')

@section('title', 'Event dan Budaya - Dolan Wonosobo')

@section('content')
    <x-page-header judul="Event dan Budaya" sub="Ikuti acara dan kenali tradisi Wonosobo" />

    <section class="container py-4">
        <x-filter-bar route="events.index" :pilihan="['event' => 'Event', 'budaya' => 'Budaya']" :filter="$filter" :q="$q" placeholder="Cari event atau budaya" />

        @if ($events->isNotEmpty())
            <h2 class="mb-3">Event</h2>
            @foreach ($events as $event)
                <x-item-list :judul="$event->nama" :deskripsi="$event->deskripsi" :foto="$event->foto"
                    :info="[$event->status, $event->waktu, $event->lokasi]" :href="route('events.show', $event)" warna="koral" />
            @endforeach
        @endif

        @if ($cultures->isNotEmpty())
            <h2 class="mb-3 mt-4">Budaya</h2>
            @foreach ($cultures as $culture)
                <x-item-list :judul="$culture->nama" :deskripsi="$culture->deskripsi" :foto="$culture->foto"
                    :info="[$culture->jenis]" :href="route('cultures.show', $culture)" warna="koral" />
            @endforeach
        @endif

        @if ($events->isEmpty() && $cultures->isEmpty())
            <p>Tidak ada data yang cocok. Coba kata kunci lain.</p>
        @endif
    </section>
@endsection
