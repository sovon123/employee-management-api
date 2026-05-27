<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Find user by email
        $user = User::where('email', $request->email)->first();

        // Check user and password
        if (!$user || !Hash::check($request->password, $user->password)) {

            return response()->json([
                'success' => false,
                'message' => 'Invalid Credentials'
            ], 401);
        }

        // Login success
        return response()->json([
            'success' => true,
            'message' => 'Login Successful',
            'user' => $user
        ]);
    }
}