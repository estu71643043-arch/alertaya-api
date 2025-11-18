<?php

namespace App\Http\Controllers\Usuarios;

use App\Http\Controllers\Controller;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuariosController extends Controller
{
    // 🔹 Listar todos los usuarios
    public function index()
    {
        $usuarios = Usuario::all();
        return response()->json($usuarios, 200);
    }

    // 🔹 Registrar un nuevo usuario
    public function store(Request $request)
    {
        $request->validate([
            'usu_dni' => 'required|unique:alrt_usu,usu_dni',
            'usu_nomb' => 'required|string|max:100',
            'usu_ape' => 'required|string|max:100',
            'usu_correo' => 'required|email|unique:alrt_usu,usu_correo',
            'usu_celu' => 'nullable|string|max:15',
            'usu_contrasenia' => 'required|string|min:6'
        ]);

        $usuario = Usuario::create([
            'usu_dni' => $request->usu_dni,
            'usu_nomb' => $request->usu_nomb,
            'usu_ape' => $request->usu_ape,
            'usu_correo' => $request->usu_correo,
            'usu_celu' => $request->usu_celu,
            'usu_contrasenia' => Hash::make($request->usu_contrasenia)
        ]);

        return response()->json([
            'message' => 'Usuario registrado correctamente',
            'data' => $usuario
        ], 201);
    }

    public function destroy($id)
    {
        $usuario = Usuario::find($id);

        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        $usuario->delete();

        return response()->json(['message' => 'Usuario eliminado correctamente'], 200);
    }
}
