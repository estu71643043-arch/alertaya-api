<?php

namespace App\Http\Controllers\Reportes;

use App\Http\Controllers\Controller;
use App\Models\Reporte;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ReportesController extends Controller
{

    public function store(Request $request)
    {
        $request->validate([
            'usu_id'   => 'required|exists:alrt_usu,usu_id',
            'ubi_id'   => 'required|exists:alrt_ubi,ubi_id',
            'rep_tip'  => 'required|string|max:50',
            'rep_desc' => 'required|string|max:1000',
            'rep_img'  => 'nullable|string|max:255',
        ]);

        $reporte = Reporte::create($request->all());

        return response()->json([
            'message' => 'Reporte registrado correctamente',
            'data'    => $reporte,
        ], 201);
    }


    public function index()
    {
        $reportes = Reporte::with(['usuario', 'ubicacion'])
            ->orderBy('rep_fecing', 'desc')
            ->get();

        return response()->json($reportes, 200);
    }


    public function show($id)
    {
        $reporte = Reporte::with([
            'usuario',
            'ubicacion',
            'detalles' => fn($q) => $q->orderBy('detrep_id', 'desc'),
        ])->find($id);

        if (!$reporte) {
            return response()->json(['message' => 'Reporte no encontrado'], 404);
        }

        return response()->json($reporte, 200);
    }


    public function byUser($id)
    {
        $reportes = Reporte::where('usu_id', $id)
            ->with('ubicacion')
            ->orderBy('rep_fecing', 'desc')
            ->get();

        if ($reportes->isEmpty()) {
            return response()->json(['message' => 'No se encontraron reportes'], 404);
        }

        return response()->json($reportes, 200);
    }


    public function byTipo($tipo)
    {
        $reportes = Reporte::whereRaw('LOWER(rep_tip) = ?', [strtolower($tipo)])
            ->orderBy('rep_fecing', 'desc')
            ->get();

        if ($reportes->isEmpty()) {
            return response()->json(['message' => 'No hay reportes de este tipo'], 404);
        }

        return response()->json($reportes, 200);
    }


    public function updateEstadoPrioridad(Request $request, $id)
    {
        $request->validate([
            'rep_estado' => 'nullable|in:P,E,A', // P=Pendiente, E=En investigación, A=Atendido
            'rep_prior'  => 'nullable|in:A,M,B', // A=Alta, M=Media, B=Baja
        ]);

        $reporte = Reporte::find($id);
        if (!$reporte) {
            return response()->json(['message' => 'Reporte no encontrado'], 404);
        }

        $cambios = [];

        if ($request->filled('rep_estado')) {
            $cambios['rep_estado'] = $request->rep_estado;

            if ($request->rep_estado === 'A') {
                // Marcar fecha de cierre solo cuando queda atendido
                $cambios['rep_fecfin'] = Carbon::now('America/Lima');
            } else {
                // Si vuelve a P o E, retiramos la fecha de cierre
                $cambios['rep_fecfin'] = null;
            }
        }

        if ($request->filled('rep_prior')) {
            $cambios['rep_prior'] = $request->rep_prior;
        }

        if (empty($cambios)) {
            return response()->json(['message' => 'Nada que actualizar'], 422);
        }

        $reporte->update($cambios);

        return response()->json([
            'message' => 'Actualizado correctamente',
            'data'    => $reporte,
        ], 200);
    }


    public function destroy($id)
    {
        $reporte = Reporte::find($id);
        if (!$reporte) {
            return response()->json(['message' => 'Reporte no encontrado'], 404);
        }

        $reporte->delete();

        return response()->json(['message' => 'Eliminado correctamente'], 200);
    }
}
