<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prestation;
use Illuminate\Http\Request;

class PrestationController extends Controller
{
    public function index()
    {
        return response()->json(Prestation::all(), 200);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'libelle' => 'required|string|max:255',
            'description' => 'nullable|string',
            'tarif' => 'required|numeric|min:0',
        ]);

        return response()->json(Prestation::create($data), 201);
    }

    public function show(Prestation $prestation)
    {
        return response()->json($prestation, 200);
    }

    public function update(Request $request, Prestation $prestation)
    {
        $data = $request->validate([
            'libelle' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'tarif' => 'sometimes|required|numeric|min:0',
        ]);

        $prestation->update($data);

        return response()->json($prestation, 200);
    }

    public function destroy(Prestation $prestation)
    {
        $prestation->delete();

        return response()->json(['message' => 'Prestation supprimée'], 200);
    }
}