<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CourtCase extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'case_number',
        'court_name',
        'case_type',
        'case_title',
        'petitioner',
        'respondent',
        'filing_date',
        'status'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'filing_date' => 'date',
        ];
    }
}
