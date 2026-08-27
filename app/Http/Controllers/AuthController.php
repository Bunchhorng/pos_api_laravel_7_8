<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request){
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|string|max:100|unique:users,email',
            'password' => 'required|string'
        ]);

        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);

        $token = $user->createToken('device-name')->plainTextToken;
        return response()->json([
            'message'=>'Registered successfully!',
            'user'=>$user,
            'Token'=> $token
        ], 201);
    }

    public function login(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if(!$user || !Hash::check($request->password, $user->password)){
            return response()->json(['message'=>'Invalid credentails'], 401);
        }

        $token = $user->createToken('device-name')->plainTextToken;
        return response()->json([
            'message'=>'login succesffully!',
            'Token'=>$token,
            'user'=> $user
        ], 200);
    }
}
