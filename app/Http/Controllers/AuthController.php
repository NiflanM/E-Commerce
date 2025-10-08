<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request){
         $validated = Validator::make($request->all(),[
            'name' => 'required|string|max:255',
            'email'=> 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
                'role' => $request->role ?? 'customer',

        ]);

        return response()->json(['message'=> 'User Registered Successfully','user' =>$user]);
    }
    public function login(Request $request){
        $user = User::where('email', $request->email) ->first();
        if(!$user || !\Hash::check($request->password, $user->password)){
            return response()->json(['message' => 'Invalid Credentials'], 401);
        }
       return response()->json([
  'message' => 'Login Successful',
  'user' => $user,
]);

    }
}
