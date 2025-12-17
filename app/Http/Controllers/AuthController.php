<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $r)
    {
        User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password)
        ]);

        return ['message'=>'Register sukses'];
    }

    public function login(Request $r)
    {
        $user = User::where('email',$r->email)->first();

        if (!$user || !Hash::check($r->password, $user->password)) {
            return ['message'=>'Login gagal'];
        }

        return [
            'token' => $user->createToken('token')->plainTextToken
        ];
    }
}