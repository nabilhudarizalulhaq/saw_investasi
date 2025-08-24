<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alternative extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    // public function data()
    // {
    //     return $this->hasMany(Data::class);
    // }

    public function criteriaValues()
    {
        return $this->hasMany(AlternativeCriteria::class, 'alternative_id');
    }
}
