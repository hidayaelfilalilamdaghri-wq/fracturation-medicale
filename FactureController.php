<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Facture;
use Illuminate\Http\Request;

class FactureController extends Controller
{
    public function index()
    {
        return response()->json(Facture::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'consultation_id' => 'nullable|integer|exists:consultations,id',
            'patient_id' => 'required|integer|exists:patients,id',
            'numero_facture' => 'required|string|max:100',
            'date_facture' => 'required|date',
            'montant_total' => 'required|numeric|min:0',
            'statut' => 'nullable|string|max:50',
        ]);

        return response()->json(Facture::create($data), 201);
    }

    public function show(Facture $facture)
    {
        return response()->json($facture, 200);
    }

    public function update(Request $request, Facture $facture)
    {
        $data = $request->validate([
            'consultation_id' => 'nullable|integer|exists:consultations,id',
            'patient_id' => 'sometimes|required|integer|exists:patients,id',
            'numero_facture' => 'sometimes|required|string|max:100',
            'date_facture' => 'sometimes|required|date',
            'montant_total' => 'sometimes|required|numeric|min:0',
            'statut' => 'nullable|string|max:50',
        ]);

        $facture->update($data);

        return response()->json($facture, 200);
    }

    public function destroy(Facture $facture)
    {
        $facture->delete();

        return response()->json(['message' => 'Facture supprimée'], 200);
    }
}