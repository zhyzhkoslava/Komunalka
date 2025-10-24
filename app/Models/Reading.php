<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reading extends Model
{
    protected $fillable = [
        'meter_id',
        'date',
        'value',
        'difference',
        'photo',
    ];

    protected $dates = ['date'];

    public function meter()
    {
        return $this->belongsTo(Meter::class);
    }
}
