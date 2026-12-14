<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class PerfilController extends Controller
{
    
    public function __invoke(?int $id = null)
    {   
        if($id) {
            $usuario = User::with('modulosMatriculados')->findOrFail($id); 
        } else {
            $usuario = auth()->user();
            $usuario?->load('modulosMatriculados');

        }
        
        return view('perfil', ['id' => $id, 'usuario' => $usuario]);
    }
}
