<?php

namespace App\Http\Controllers;

use App\Models\Reglage;
use Illuminate\Http\Request;

class ReglageController extends Controller
{
    public function edit()
    {
        return view('reglages', ['valeurs' => array_map(fn ($c) => config($c), Reglage::CONFIG)]);
    }

    public function update(Request $request)
    {
        $donnees = $request->validate([
            'nom'       => ['required', 'string', 'max:60'],
            'adresse'   => ['nullable', 'string', 'max:120'],
            'telephone' => ['nullable', 'regex:/^[0-9+ ]{6,20}$/'],
            'horaires'  => ['nullable', 'string', 'max:120'],
            'message'   => ['nullable', 'string', 'max:120'],
        ]);

        foreach (array_keys(Reglage::CONFIG) as $cle) {
            Reglage::updateOrCreate(['cle' => $cle], ['valeur' => $donnees[$cle] ?? null]);
        }

        return redirect()->route('reglages')->with('succes', __('Informations enregistrées.'));
    }
}
