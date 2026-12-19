<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CouverturePatient;
use Illuminate\Http\Request;

class CouverturePatientController extends Controller
{
    public function index()
    {
        return response()->json(CouverturePatient::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'patient_id' => 'required|integer|exists:patients,id',
            'assurance_id' => 'required|integer|exists:assurances,id',
            'numero_police' => 'required|string|max:100',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
        ]);

        return response()->json(CouverturePatient::create($data), 201);
    }

    public function show(CouverturePatient $couverturePatient)
    {
        return response()->json($couverturePatient, 200);
    }

    public function update(Request $request, CouverturePatient $couverturePatient)
    {
        $data = $request->validate([
            'patient_id' => 'sometimes|required|integer|exists:patients,id',
            'assurance_id' => 'sometimes|required|integer|exists:assurances,id',
            'numero_police' => 'sometimes|required|string|max:100',
            'date_debut' => 'nullable|date',
            'date_fin' => 'nullable|date',
        ]);

        $couverturePatient->update($data);

        return response()->json($couverturePatient, 200);
    }

    public function destroy(CouverturePatient $couverturePatient)
    {
        $couverturePatient->delete();

        return response()->json(['message' => 'Couverture patient supprimée'], 200);
    }
}