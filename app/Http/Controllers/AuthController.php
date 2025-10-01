<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login'); 
    }


    public function login(Request $request)
    {
        $correo = $request->input('username'); 
        $password = $request->input('password');


        $usuario = DB::select('CALL sp_Usuario_Login(?, ?)', [$correo, $password]);

        if (count($usuario) > 0) {
            $usuario = $usuario[0];

            Session::put('usuario_id', $usuario->id);
            Session::put('usuario_nombre', $usuario->Nombres);

            return redirect('/dashboard'); 
        } else {
            return back()->with('error', 'Usuario o contraseña incorrectos');
        }
    }


    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }


    public function register(Request $request)
{
    $nombres = $request->input('name');
    $correo = $request->input('username');
    $password = $request->input('password');


    DB::statement('CALL sp_Usuario_Guardar(?, ?, ?)', [$nombres, $correo, $password]);

    return redirect('/login')->with('success', 'Usuario registrado correctamente');
}

 public function changePassword(Request $request)
{
    $correo = $request->input('username');
    $passwordViejo = $request->input('old_password');
    $passwordNuevo = $request->input('new_password');


    $usuario = DB::select('CALL sp_Usuario_Login(?, ?)', [$correo, $passwordViejo]);

    if (count($usuario) > 0) {
        DB::statement('CALL sp_Usuario_Update(?, ?)', [$correo, $passwordNuevo]);
        return redirect('/login')->with('success', 'Contraseña actualizada correctamente');
    } else {
        return back()->with('error', 'Usuario o contraseña actual incorrectos');
    }
}


}
