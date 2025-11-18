<?php

namespace App\Http\Controllers\detalle;

use App\Http\Controllers\Controller;
use App\Models\DetalleReporte;
use Illuminate\Http\Request;

class DetalleReportesController extends Controller
{
    // LISTAR TODOS LOS DETALLES
    public function all()
    {
        return response()->json(
            DetalleReporte::with(['reporte', 'admin'])->get()
        );
    }

    // CREAR DETALLE (usa rep_id desde la URL)
    public function store(Request $request, $rep_id)
    {
        $validated = $request->validate([
            'admin_id'   => 'required|string',
            'detrep_obs' => 'required|string'
        ]);

        $detalle = DetalleReporte::create([
            'rep_id'     => $rep_id,
            'admin_id'   => $validated['admin_id'],
            'detrep_obs' => $validated['detrep_obs']
        ]);

        return response()->json([
            'message' => 'Detalle creado correctamente',
            'data'    => $detalle
        ], 201);
    }

    // ACTUALIZAR DETALLE POR rep_id
    public function update(Request $request, $rep_id)
    {
        $detalle = DetalleReporte::where('rep_id', $rep_id)->first();

        if (!$detalle) {
            return response()->json(['error' => 'Detalle no encontrado'], 404);
        }

        $validated = $request->validate([
            'admin_id'   => 'string',
            'detrep_obs' => 'string'
        ]);

        $detalle->update($validated);

        return response()->json([
            'message' => 'Detalle actualizado correctamente',
            'data'    => $detalle
        ]);
    }

    // ELIMINAR DETALLE POR rep_id
    public function destroy($rep_id)
    {
        $detalle = DetalleReporte::where('rep_id', $rep_id)->first();

        if (!$detalle) {
            return response()->json(['error' => 'Detalle no encontrado'], 404);
        }

        $detalle->delete();

        return response()->json([
            'message' => 'Detalle eliminado correctamente'
        ]);
    }
}
