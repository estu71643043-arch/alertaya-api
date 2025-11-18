<?php

namespace App\Http\Controllers\Ubicaciones;

use App\Http\Controllers\Controller;
use App\Models\Ubicacion;
use Illuminate\Http\Request;

class UbicacionesController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'ubi_lat' => 'required|numeric',
            'ubi_lon' => 'required|numeric',
            'ubi_direc' => 'required|string|max:255',
            'ubi_distrito' => 'required|string|max:100',
            'ubi_ref' => 'nullable|string|max:255'
        ]);

        $ubicacion = Ubicacion::create($request->all());

        return response()->json([
            'message' => 'Ubicación registrada correctamente',
            'data' => $ubicacion
        ], 201);
    }
}
