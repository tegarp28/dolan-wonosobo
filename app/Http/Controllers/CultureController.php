<?php

namespace App\Http\Controllers;

use App\Models\Culture;

class CultureController extends Controller
{
    public function show(Culture $culture)
    {
        $lainnya = Culture::whereKeyNot($culture->id)->take(3)->get();

        return view('cultures.show', compact('culture', 'lainnya'));
    }
}
