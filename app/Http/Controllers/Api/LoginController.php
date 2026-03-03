<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function __invoke(Request $request)
    {
         $validator = Validator::make($request->all(), [
            'email' => 'required',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $credentials = $request->only('email', 'password');
        $token = auth()->guard('api')->attempt($credentials);
       
         if (!$token) {
            return response()->json([
                'success' => false,
                'message' => 'User atau password salah',
          ], 401);

        };

        return response()->json([
            'success' => true,
            'message' => 'Login Berhasil',
            'user'    => auth()->guard('api')->user(),
            'token'   => $token
        ], 200);
    }
}