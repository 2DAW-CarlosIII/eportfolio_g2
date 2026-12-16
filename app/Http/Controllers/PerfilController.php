<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PerfilController extends Controller
{
    
    public function __invoke(?int $id = null)
    {
        if ($id == null) {
            $usuario = auth()->user();
            if ($usuario) {
                $usuario->load(['modulosMatriculados']);
            }
        } else {
            $usuario = User::with(['modulosMatriculados'])->findOrFail($id);
            
        }

        return view('perfil', ['id' => $id, 'usuario' => $usuario]);
    }
}
