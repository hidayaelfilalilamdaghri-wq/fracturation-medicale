<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Medecin;
use Illuminate\Http\Request;

class MedecinController extends Controller
{
    public function index()
    {
        return response()->json(Medecin::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'specialite' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        return response()->json(Medecin::create($data), 201);
    }

    public function show(Medecin $medecin)
    {
        return response()->json($medecin, 200);
    }

    public function update(Request $request, Medecin $medecin)
    {
        $data = $request->validate([
            'nom' => 'sometimes|required|string|max:255',
            'prenom' => 'sometimes|required|string|max:255',
            'specialite' => 'nullable|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $medecin->update($data);

        return response()->json($medecin, 200);
    }

    public function destroy(Medecin $medecin)
    {
        $medecin->delete();

        return response()->json(['message' => 'Médecin supprimé'], 200);
    }
}