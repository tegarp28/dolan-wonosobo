<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    // $event->status
    public function getStatusAttribute(): string
    {
        if (today()->lt($this->tanggal_mulai)) {
            return 'Akan datang';
        }

        return today()->gt($this->tanggal_selesai) ? 'Selesai' : 'Berlangsung';
    }

    // $event->waktu
    public function getWaktuAttribute(): string
    {
        if ($this->jadwal) {
            return $this->jadwal;
        }

        $mulai = $this->tanggal_mulai->locale('id')->translatedFormat('j F Y');
        $selesai = $this->tanggal_selesai->locale('id')->translatedFormat('j F Y');

        return $mulai === $selesai ? $mulai : "$mulai - $selesai";
    }
}
