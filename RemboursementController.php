<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Remboursement;
use Illuminate\Http\Request;

class RemboursementController extends Controller
{
    public function index()
    {
        return response()->json(Remboursement::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'facture_id' => 'required|integer|exists:factures,id',
            'assurance_id' => 'nullable|integer|exists:assurances,id',
            'montant_demande' => 'required|numeric|min:0',
            'montant_rembourse' => 'nullable|numeric|min:0',
            'statut' => 'nullable|string|max:50',
        ]);

        return response()->json(Remboursement::create($data), 201);
    }

    public function show(Remboursement $remboursement)
    {
        return response()->json($remboursement, 200);
    }

    public function update(Request $request, Remboursement $remboursement)
    {
        $data = $request->validate([
            'facture_id' => 'sometimes|required|integer|exists:factures,id',
            'assurance_id' => 'nullable|integer|exists:assurances,id',
            'montant_demande' => 'sometimes|required|numeric|min:0',
            'montant_rembourse' => 'nullable|numeric|min:0',
            'statut' => 'nullable|string|max:50',
        ]);

        $remboursement->update($data);

        return response()->json($remboursement, 200);
    }

    public function destroy(Remboursement $remboursement)
    {
        $remboursement->delete();

        return response()->json(['message' => 'Remboursement supprimé'], 200);
    }
}