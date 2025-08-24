<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Input extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_code',
        'alternative_id',
    ];

    public function data()
    {
        return $this->hasMany(Data::class);
    }

    public function alternative()
    {
        return $this->belongsTo(Alternative::class);
    }
}
