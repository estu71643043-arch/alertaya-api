<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Administrador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'admin_correo' => 'required|email',
            'admin_contrasenia' => 'required|string'
        ]);

        $admin = Administrador::where('admin_correo', $request->admin_correo)->first();

        if (!$admin || !Hash::check($request->admin_contrasenia, $admin->admin_contrasenia)) {
            return response()->json(['message' => 'Credenciales inválidas'], 401);
        }

        return response()->json([
            'message' => 'Inicio de sesión exitoso',
            'data' => $admin
        ], 200);
    }
}
