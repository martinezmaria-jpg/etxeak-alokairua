<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Alokailua extends Model
{
    protected $table = 'alokailuak';
    protected $fillable = ['izena', 'etxea_id'];

    public function etxea() { return $this->belongsTo(Etxea::class); }
}