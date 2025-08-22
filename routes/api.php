<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Aquí definimos las rutas de la API para registro, login y CRUD de usuarios.
| Cada endpoint está documentado para cumplir con la evidencia solicitada.
|--------------------------------------------------------------------------
*/

// =======================
//  ENDPOINT DE REGISTRO
// =======================
Route::post('/register', function (Request $request) {
    // Validar datos de entrada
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

    // Crear usuario y guardar en la base de datos
    $usuario = Usuario::create([
        'nombres' => $request->nombres,
        'apellidos' => $request->apellidos,
        'documento_identidad' => $request->documento_identidad,
        'fecha_nacimiento' => $request->fecha_nacimiento,
        'correo' => $request->correo,
        'telefono' => $request->telefono,
        'direccion' => $request->direccion,
        'usuario' => $request->usuario,
        'contraseña' => Hash::make($request->contraseña), // 🔐 Se encripta la contraseña
        'rol' => $request->rol,
    ]);

    // Respuesta en formato JSON
    return response()->json([
        'message' => 'Usuario registrado correctamente',
        'usuario' => $usuario
    ], 201);
});

// =======================
//  ENDPOINT DE LOGIN
// =======================
Route::post('/login', function (Request $request) {
    // Validar datos recibidos
    $request->validate([
        'usuario' => 'required|string',
        'contraseña' => 'required|string',
    ]);

    // Buscar usuario por "usuario" o "correo"
    $usuario = Usuario::where('usuario', $request->usuario)
                ->orWhere('correo', $request->usuario)
                ->first();

    // Verificar existencia y contraseña
    if (!$usuario || !Hash::check($request->contraseña, $usuario->contraseña)) {
        return response()->json(['error' => 'Error en la autentificación, credenciales inválidas'], 401);
    }

    // Si pasa la verificación → login exitoso
    return response()->json([
        'message' => 'Autenticación satisfactoria',
        'usuario' => $usuario
    ], 200);
});

// =======================
//  CRUD DE USUARIOS
// =======================
Route::get('/usuarios', [UsuarioController::class, 'index']);        
Route::get('/usuarios/{id}', [UsuarioController::class, 'show']);   
Route::post('/usuarios', [UsuarioController::class, 'store']);      
Route::put('/usuarios/{id}', [UsuarioController::class, 'update']); 
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);
