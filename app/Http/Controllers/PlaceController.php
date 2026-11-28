<?php

namespace App\Http\Controllers;

use App\Models\Place;
use Illuminate\Http\Request;

class PlaceController extends Controller
{
    public function wisata(Request $request)
    {
        return $this->daftar($request, 'wisata', 'kecamatan', 'Wisata Wonosobo', 'Pilih tujuan dolanmu berikutnya');
    }

    public function kuliner(Request $request)
    {
        return $this->daftar($request, 'kuliner', 'jenis', 'Kuliner Wonosobo', 'Cicipi rasa khas dataran tinggi');
    }

    public function show(Place $place)
    {
        $lainnya = Place::where('category_id', $place->category_id)
            ->whereKeyNot($place->id)
            ->inRandomOrder()
            ->take(3)
            ->get();

        return view('places.show', compact('place', 'lainnya'));
    }

    private function daftar(Request $request, string $kategori, string $kolom, string $judul, string $sub)
    {
        $q = $request->string('q')->trim()->value();
        $filter = $request->string('filter')->value();
        $dasar = Place::whereRelation('category', 'slug', $kategori);

        // Pilihan tombol filter diambil dari data yang ada
        $pilihan = (clone $dasar)->whereNotNull($kolom)->distinct()->orderBy($kolom)->pluck($kolom);

        $items = $dasar
            ->when($filter !== '', fn ($query) => $query->where($kolom, $filter))
            ->when($q !== '', fn ($query) => $query->where(function ($cari) use ($q) {
                $cari->where('nama', 'like', "%{$q}%")
                    ->orWhere('deskripsi', 'like', "%{$q}%");
            }))
            ->orderBy('id')
            ->paginate(8)
            ->withQueryString();

        return view('places.index', compact('items', 'pilihan', 'filter', 'q', 'kategori', 'judul', 'sub'));
    }
}
