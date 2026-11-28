<?php

namespace App\Http\Controllers;

use App\Models\Culture;
use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->trim()->value();
        $filter = $request->string('filter')->value();

        $cari = fn ($query) => $query->when($q !== '', fn ($query) => $query->where(function ($sub) use ($q) {
            $sub->where('nama', 'like', "%{$q}%")
                ->orWhere('deskripsi', 'like', "%{$q}%");
        }));

        $events = $filter === 'budaya'
            ? collect()
            : $cari(Event::query())->orderByDesc('tanggal_mulai')->get();

        $cultures = $filter === 'event'
            ? collect()
            : $cari(Culture::query())->orderBy('id')->get();

        return view('events.index', compact('events', 'cultures', 'filter', 'q'));
    }

    public function show(Event $event)
    {
        $lainnya = Event::whereKeyNot($event->id)->orderByDesc('tanggal_mulai')->take(3)->get();

        return view('events.show', compact('event', 'lainnya'));
    }
}
