<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use Illuminate\Http\Request;

class PaiementController extends Controller
{
    public function index()
    {
        return response()->json(Paiement::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'facture_id' => 'required|integer|exists:factures,id',
            'montant' => 'required|numeric|min:0',
            'date_paiement' => 'required|date',
            'mode_paiement' => 'nullable|string|max:50',
        ]);

        return response()->json(Paiement::create($data), 201);
    }

    public function show(Paiement $paiement)
    {
        return response()->json($paiement, 200);
    }

    public function update(Request $request, Paiement $paiement)
    {
        $data = $request->validate([
            'facture_id' => 'sometimes|required|integer|exists:factures,id',
            'montant' => 'sometimes|required|numeric|min:0',
            'date_paiement' => 'sometimes|required|date',
            'mode_paiement' => 'nullable|string|max:50',
        ]);

        $paiement->update($data);

        return response()->json($paiement, 200);
    }

    public function destroy(Paiement $paiement)
    {
        $paiement->delete();

        return response()->json(['message' => 'Paiement supprimé'], 200);
    }
}