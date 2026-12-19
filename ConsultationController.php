<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index()
    {
        return response()->json(Consultation::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer|exists:patients,id',
            'medecin_id' => 'required|integer|exists:medecins,id',
            'date_consultation' => 'required|date',
            'motif' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        return response()->json(Consultation::create($data), 201);
    }

    public function show(Consultation $consultation)
    {
        return response()->json($consultation, 200);
    }

    public function update(Request $request, Consultation $consultation)
    {
        $data = $request->validate([
            'patient_id' => 'sometimes|required|integer|exists:patients,id',
            'medecin_id' => 'sometimes|required|integer|exists:medecins,id',
            'date_consultation' => 'sometimes|required|date',
            'motif' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $consultation->update($data);

        return response()->json($consultation, 200);
    }

    public function destroy(Consultation $consultation)
    {
        $consultation->delete();

        return response()->json(['message' => 'Consultation supprimée'], 200);
    }
}