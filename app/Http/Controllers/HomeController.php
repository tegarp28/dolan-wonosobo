<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Place;

class HomeController extends Controller
{
    public function index()
    {
        $wisata = $this->highlight('wisata');
        $kuliner = $this->highlight('kuliner');

        // Event yang belum selesai, dimulai dari yang paling dekat
        $event = Event::whereDate('tanggal_selesai', '>=', today())
            ->orderBy('tanggal_mulai')
            ->first();

        return view('home', compact('wisata', 'kuliner', 'event'));
    }

    private function highlight(string $kategori)
    {
        return Place::whereRelation('category', 'slug', $kategori)
            ->where('is_highlight', true)
            ->orderBy('id')
            ->take(3)
            ->get();
    }
}
