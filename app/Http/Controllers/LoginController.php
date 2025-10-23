<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserLoginRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function login(UserLoginRequest $request)
    {
        $data = $request->validated();

        if(Auth::attempt(['email' => $data['email'], 'password' => $data['password']])){
            $user = Auth::user();
            $token = $user->createToken("api_token")->plainTextToken;

            return response()->json([
                'message' => 'success',
                'user' => $user,
                'token' => $token
            ]);
        } else {
            return response()->json([
                'message' => 'error'
            ], 401);
        }
    }
}
