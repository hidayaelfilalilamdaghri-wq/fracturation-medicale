<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LigneFacture;
use Illuminate\Http\Request;

class LigneFactureController extends Controller
{
    public function index()
    {
        return response()->json(LigneFacture::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'facture_id' => 'required|integer|exists:factures,id',
            'prestation_id' => 'required|integer|exists:prestations,id',
            'quantite' => 'required|integer|min:1',
            'prix_unitaire' => 'required|numeric|min:0',
            'montant_ligne' => 'nullable|numeric|min:0',
        ]);

        if (!isset($data['montant_ligne'])) {
            $data['montant_ligne'] = $data['quantite'] * $data['prix_unitaire'];
        }

        return response()->json(LigneFacture::create($data), 201);
    }

    public function show(LigneFacture $ligneFacture)
    {
        return response()->json($ligneFacture, 200);
    }

    public function update(Request $request, LigneFacture $ligneFacture)
    {
        $data = $request->validate([
            'facture_id' => 'sometimes|required|integer|exists:factures,id',
            'prestation_id' => 'sometimes|required|integer|exists:prestations,id',
            'quantite' => 'sometimes|required|integer|min:1',
            'prix_unitaire' => 'sometimes|required|numeric|min:0',
            'montant_ligne' => 'nullable|numeric|min:0',
        ]);

        $ligneFacture->update($data);

        return response()->json($ligneFacture, 200);
    }

    public function destroy(LigneFacture $ligneFacture)
    {
        $ligneFacture->delete();

        return response()->json(['message' => 'Ligne de facture supprimée'], 200);
    }
}