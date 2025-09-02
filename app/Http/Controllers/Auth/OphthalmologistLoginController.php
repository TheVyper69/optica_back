<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
 use Illuminate\Support\Facades\Auth;

class OphthalmologistLoginController extends Controller
{
   
public function login(Request $request)
{
    $credentials = $request->only('email', 'password');

    if (Auth::guard('ophthalmologist')->attempt($credentials)) {
        return redirect()->intended('/dashboard-oftalmologo');
    }

    return back()->withErrors(['email' => 'Credenciales incorrectas.']);
}
}
