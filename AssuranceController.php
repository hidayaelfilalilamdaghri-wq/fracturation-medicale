<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assurance;
use Illuminate\Http\Request;

class AssuranceController extends Controller
{
    public function index()
    {
        return response()->json(Assurance::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'taux_couverture' => 'nullable|numeric|min:0|max:100',
            'telephone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        return response()->json(Assurance::create($data), 201);
    }

    public function show(Assurance $assurance)
    {
        return response()->json($assurance, 200);
    }

    public function update(Request $request, Assurance $assurance)
    {
        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'taux_couverture' => 'nullable|numeric|min:0|max:100',
            'telephone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $assurance->update($data);

        return response()->json($assurance, 200);
    }

    public function destroy(Assurance $assurance)
    {
        $assurance->delete();

        return response()->json(['message' => 'Assurance supprimée'], 200);
    }
}