<?php

namespace App\Http\Controllers;

use App\Models\Etxea;
use Illuminate\Http\Request;

class EtxeaController extends Controller
{
    public function index()
    {
        return view('etxeak.index', ['etxeak' => Etxea::all()]);
    }

    public function edit(Etxea $etxea)
    {
        return view('etxeak.edit', compact('etxea'));
    }

    public function update(Request $request, Etxea $etxea)
    {
        $data = $request->validate([
            'helbidea' => 'required|string|max:255',
            'logela_kopurua' => 'required|integer|min:1',
            'eraikuntza_urtea' => 'required|integer|min:1800|max:' . date('Y'),
        ]);

        $etxea->update($data);

        return redirect()->route('etxeak.index')->with('ok', 'Etxea eguneratuta');
    }
}