<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Data extends Model
{
    use HasFactory;

    protected $fillable = [
        'input_id',
        'criteria_id',
        // 'alternative_id',
        'value'
    ];

    public function input()
    {
        return $this->belongsTo(Input::class);
    }

    public function criteria()
    {
        return $this->belongsTo(Criteria::class);
    }

    // public function alternative()
    // {
    //     return $this->belongsTo(Alternative::class);
    // }
}
