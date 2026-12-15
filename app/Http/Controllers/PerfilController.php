<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PerfilController extends Controller
{
    
    public function __invoke(?int $id = null)
    {
        $usuario = $id === null
        ? auth()->user()
        : User::with(['modulosMatriculados'])->findOrFail($id);

        return view('perfil', ['id' => $id, 'usuario' => $usuario]);
    }
}
