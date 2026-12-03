<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Token;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Exception;

class UserController extends Controller
{
    // Función de obtener los 10 primeros usuarios
    public function getUsers()
    {
        try {
            $users = User::limit(10)->get();

            return response()->json([
                'success' => true,
                'message' => 'Usuarios obtenidos correctamente',
                'data' => $users
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
                'data' => null
            ]);
        }
    }

    // Funcion de create para crear usuarios. La contraseña debe estar hasheada
    public function createUser(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => ['required', 'string', 'max:255'],
                'email' => ['required', 'email', 'max:255', 'unique:users'],
                'password' => ['required', 'string', 'min:8']
            ]);

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Usuario creado exitosamente',
                'data' => $user
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
                'data' => null
            ]);
        }
    }

    public function login(Request $request)
    {
        try {
            $data = $request->validate([
                'email' => ['required', 'email', 'max:255'],
                'password' => ['required', 'string', 'min:8']
            ]);

            // Using array access as requested via the screenshot standard
            $user = User::where('email', $data['email'])->first();

            // Verificar si la contraseña es correcta
            if (!$user || !Hash::check($data['password'], $user->password)) {
                throw new Exception('Credenciales incorrectas');
            }

            $oldToken = Token::where('user_id', $user->id)->first();
            if ($oldToken) {
                $oldToken->delete();
            }

            $token = hash('sha256', Str::random(64));
            Token::create([
                'user_id' => $user->id,
                'token' => $token
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Login exitoso',
                'data' => $token
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
                'data' => null
            ]);
        }
    }

    // Función de updatename que actualice el nombre de usuario pasándole solo el token y el nuevo nombre
    public function updateName(Request $request)
    {
        try {
            $data = $request->validate([
                'token' => ['required', 'string'],
                'name' => ['required', 'string', 'max:255']
            ]);

            $tokenObj = Token::where('token', $data['token'])->first();
            if (!$tokenObj) {
                throw new Exception('Token inválido o expirado');
            }

            $user = User::find($tokenObj->user_id);
            if (!$user) {
                throw new Exception('Usuario no encontrado');
            }

            $user->name = $data['name'];
            $user->save();

            return response()->json([
                'success' => true,
                'message' => 'Nombre de usuario actualizado',
                'data' => $user
            ]);
        } catch (Exception $exception) {
            return response()->json([
                'success' => false,
                'message' => $exception->getMessage(),
                'data' => null
            ]);
        }
    }
}
