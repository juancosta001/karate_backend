<?php
namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Registrar un nuevo usuario
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        // Crear el usuario
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Crear un token de acceso para el usuario
        $token = $user->createToken('karate-dojo-token')->plainTextToken;

        // Retornar el token de acceso
        return response()->json(['token' => $token], 201);
    }

    // Iniciar sesión de un usuario
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        // Intentar autenticar al usuario
        if (Auth::attempt($validated)) {
            $user = Auth::user();
            $token = $user->createToken('karate-dojo-token')->plainTextToken;

            return response()->json(['token' => $token], 200);
        }

        // Si las credenciales no son válidas
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
}
