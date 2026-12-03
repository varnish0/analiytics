<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::paginate(10));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return response()->json(['message' => 'Usuario creado', 'user' => $user], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        return response()->json(['message' => 'Login exitoso', 'user' => $user]);
    }

    private function validateCredentials($email, $password)
    {
        $user = User::where('email', $email)->first();
        if (!$user || !Hash::check($password, $user->password)) {
            return null;
        }
        return $user;
    }

    public function updateUsername(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'new_username' => 'required|string|max:255'
        ]);

        $user = $this->validateCredentials($request->email, $request->password);
        if (!$user) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        $user->name = $request->new_username;
        $user->save();

        return response()->json(['message' => 'Username actualizado', 'user' => $user]);
    }

    public function updateEmail(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'new_email' => 'required|email|unique:users,email'
        ]);

        $user = $this->validateCredentials($request->email, $request->password);
        if (!$user) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        $user->email = $request->new_email;
        $user->save();

        return response()->json(['message' => 'Email actualizado', 'user' => $user]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'new_password' => 'required|string|min:8'
        ]);

        $user = $this->validateCredentials($request->email, $request->password);
        if (!$user) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['message' => 'Contraseña actualizada', 'user' => $user]);
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $user = $this->validateCredentials($request->email, $request->password);
        if (!$user) {
            return response()->json(['message' => 'Credenciales incorrectas'], 401);
        }

        $user->delete();

        return response()->json(['message' => 'Usuario eliminado']);
    }
}
