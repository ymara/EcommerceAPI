<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{ 
    public function register(Request $request)
    {   
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|string|min:8',
        ]);
//dd($data);
        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return response()->json([
            'user'  => $user,
            'token' => $user->createToken('api-token')->plainTextToken,
        ], 201);
    }
public function login(Request $request)
{   // dd($request);
    try {
    
    if (!Auth::attempt($request->only('email', 'password'))) {
        return response()->json(['message' => 'Invalid credentials'], 401);
    }
// dd($request);
   // $request->session()->regenerate();

    return response()->json([
        'message' => 'Login success',
        'user' => Auth::user()
    ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => 'Erreur suppression',
            'error' => $e->getMessage()
        ], 500);
    }
}
    // public function login(Request $request)
    // {   $data = $request->validate([
    //         'email'    => 'required|email',
    //         'password' => 'required',
    //     ]);

    //     $user = User::where('email', $data['email'])->first();

    //     if (!$user || !Hash::check($data['password'], $user->password)) {
    //         throw ValidationException::withMessages([
    //             'email' => ['Identifiants incorrects.'],
    //         ]);
    //     }

    //     $user->tokens()->delete(); // Supprimer anciens tokens

    //     return response()->json([
    //         'user'  => $user,
    //         'token' => $user->createToken('api-token')->plainTextToken,
    //     ]);
    // }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Déconnecté avec succès.']);
    }

    public function me(Request $request)
    {
        return response()->json($request->user());
    }
}