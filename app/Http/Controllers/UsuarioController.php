<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    // Método para listar todos los usuarios
    public function index()
    {
        return response()->json(Usuario::all(), 200);
    }

    // Método para mostrar un usuario específico por ID
    public function show($id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        return response()->json($usuario, 200);
    }

    // Método para crear un nuevo usuario
    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:150',
            'apellidos' => 'required|string|max:150',
            'documento_identidad' => 'required|string|max:15|unique:usuarios',
            'fecha_nacimiento' => 'required|date',
            'correo' => 'required|email|unique:usuarios',
            'telefono' => 'required|string|max:15',
            'direccion' => 'required|string|max:150',
            'usuario' => 'required|string|max:50|unique:usuarios',
            'contraseña' => 'required|string|min:6',
            'rol' => 'required|in:Cliente,Administrador,Recepcionista',
        ]);

        $usuario = Usuario::create([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'documento_identidad' => $request->documento_identidad,
            'fecha_nacimiento' => $request->fecha_nacimiento,
            'correo' => $request->correo,
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'usuario' => $request->usuario,
            'contraseña' => Hash::make($request->contraseña), // Encriptar contraseña
            'rol' => $request->rol,
        ]);

        return response()->json($usuario, 201);
    }

    // Método para actualizar datos de un usuario
    public function update(Request $request, $id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }

        // Si se cambia la contraseña, encriptarla
        if ($request->has('contraseña')) {
            $request['contraseña'] = Hash::make($request->contraseña);
        }

        $usuario->update($request->all());
        return response()->json($usuario, 200);
    }

    // Método para eliminar un usuario
    public function destroy($id)
    {
        $usuario = Usuario::find($id);
        if (!$usuario) {
            return response()->json(['message' => 'Usuario no encontrado'], 404);
        }
        $usuario->delete();
        return response()->json(['message' => 'Usuario eliminado'], 200);
    }
}
