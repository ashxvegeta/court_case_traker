<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hearing extends Model
{
    //
    protected $fillable = [
        'hearing_date',
        'hearing_type',
        'hearing_result'
    ];

    public function courtCase(){
        return $this->belongsTo(CourtCase::class);
    }

    protected function casts(): array
    {
        return [
            'hearing_date' => 'date',
        ];
    }
}
