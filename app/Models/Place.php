<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Place extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['is_highlight' => 'boolean'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
