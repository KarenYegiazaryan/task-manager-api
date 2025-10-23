<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRegisterRequest;
use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    public function register(UserRegisterRequest $request)
    {
        $data = $request->validated();
        $user = User::create($data);

        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'message' => 'Successful',
            'data' => $user,
            'token' => $token
        ], 201);
    }
}
