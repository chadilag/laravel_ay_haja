<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class userController extends Controller
{
    public function formulaire_registre(){
        return view('registreFormulaire');
    }    

    public function registre(Request $r){
        $r->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|string|email|max:255|unique:users,email',
            'password'=>'required|string|min:8|confirmed'
        ]);

        $user = User::create([
            'name'=>$r->name,
            'email'=>$r->email,
            'password'=>Hash::make($r->password)
        ]);

        // return response([
        //     'message'=>'user registered succefilly',
        //     'user'=>$user
        // ],201);

        return redirect('/');
    }

    public function login_formulaire(){
        return view('login_formulaire');
    }

    public function login(Request $r){
        $r->validate([
            'email'=>'required|string|email',
            'password'=>'required|string'
        ]);
        if(!Auth::attempt($r->only('email','password'))){
            return response()->json([
                'message'=>'invalid password or email'
            ],401);
        }

        $user = User::where('email',$r->email)->firstOrFail();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
        'token' => $token,
        'user' => $user
]);
    }

    public function logout(){

    }
}
