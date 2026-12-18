<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Etxea;

class EtxeaApiController extends Controller
{
    public function index()
    {
        return response()->json(Etxea::all());
    }

    public function show(Etxea $etxea)
    {
        return response()->json($etxea);
    }

    public function destroy(Etxea $etxea)
    {
        $etxea->delete();

        return response()->json(['mezua' => 'Etxea ezabatuta']);
    }
}