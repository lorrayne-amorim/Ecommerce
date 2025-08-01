<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;

class UsuarioController extends Controller
{
    public function logar(Request $request){
        $data = [];

        if($request->isMethod("POST")){
            $login = $request->input("login");
            $password =  $request->input("password");

            $login = preg_replace("/[^0-9]/", "", $login);
            
            $credential = ['login' => $login, 'password' => $password];
            if(Auth::attempt($credential)){
                return redirect()->route("home");
            }else{
                 $request->session()->flash("err", "Usuário / Senha inválido");
                 return redirect()->route("logar");
            }
        }

        return view("logar", $data);
    }

     public function sair(Request $request){
        Auth::logout();
        return redirect()->route("home");
    }
}
