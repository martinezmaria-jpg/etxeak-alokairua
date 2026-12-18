<?php

namespace App\Http\Controllers;

use App\Models\Alokailua;
use App\Models\Etxea;
use Illuminate\Http\Request;

class AlokailuaController extends Controller
{
    public function index()
    {
        return view('alokailuak.index', ['alokailuak' => Alokailua::with('etxea')->get()]);
    }

    public function edit(Alokailua $alokailua)
    {
        return view('alokailuak.edit', [
            'alokailua' => $alokailua,
            'etxeak' => Etxea::all(),
        ]);
    }

    public function update(Request $request, Alokailua $alokailua)
    {
        $data = $request->validate([
            'izena' => 'required|string|max:255',
            'etxea_id' => 'required|exists:etxeak,id',
        ]);

        $alokailua->update($data);

        return redirect()->route('alokailuak.index')->with('ok', 'Alokailua eguneratuta');
    }

    public function destroy(Alokailua $alokailua)
    {
        $alokailua->delete();

        return redirect()->route('alokailuak.index')->with('ok', 'Alokailua ezabatuta');
    }
}