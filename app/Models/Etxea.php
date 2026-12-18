<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Etxea extends Model
{
    protected $table = 'etxeak';
    protected $fillable = ['helbidea', 'logela_kopurua', 'eraikuntza_urtea'];

    public function alokailuak() { return $this->hasMany(Alokailua::class); }
}


