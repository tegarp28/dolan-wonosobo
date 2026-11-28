<?php

namespace App\Http\Controllers;

use App\Models\Culture;
use App\Models\Event;
use App\Models\Place;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q = $request->string('q')->trim()->value();
        $hasil = collect();

        if ($q !== '') {
            $cari = fn ($query) => $query
                ->where('nama', 'like', "%{$q}%")
                ->orWhere('deskripsi', 'like', "%{$q}%")
                ->get();

            $hasil = collect()
                ->concat($cari(Place::query())->map(fn ($item) => [$item, route('places.show', $item)]))
                ->concat($cari(Event::query())->map(fn ($item) => [$item, route('events.show', $item)]))
                ->concat($cari(Culture::query())->map(fn ($item) => [$item, route('cultures.show', $item)]));
        }

        return view('search', compact('q', 'hasil'));
    }
}
