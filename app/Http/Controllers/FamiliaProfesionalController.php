<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\FamiliaProfesionalRequest;
use App\Models\FamiliaProfesional;

class FamiliaProfesionalController extends Controller
{
      public function index(Request $request)
    {
        $query = FamiliaProfesional::withCount('ciclos')->orderBy('nombre');

        if ($request->filled('buscar')) {
            $query->where('nombre', 'like', '%' . $request->buscar . '%');
        }

        return view('familias-profesionales.index', [
            'familiasProfesionales' => $query->get()
        ]);
    }

    public function show($id)
    {
        $familia = FamiliaProfesional::with('ciclos')->findOrFail($id);

        return view('familias-profesionales.show', [
            'id' => $id,
            'familia' => $familia
        ]);
    }


    public function create()
    {
        return view('familias-profesionales.create');
    }

    public function store(FamiliaProfesionalRequest $request)
    {
        $datos = $request->validated();

        return redirect()->route('familias-profesionales.index')
            ->with('mensaje', "Familia profesional «{$datos['nombre']}» creada.");
    }

    public function edit($id)
    {
        $familia = FamiliaProfesional::findOrFail($id);

        return view('familias-profesionales.edit', [
            'id' => $id,
            'familia' => $familia
        ]);
    }

    public function update(FamiliaProfesionalRequest $request, $id)
    {
        FamiliaProfesional::findOrFail($id);

        $datos = $request->validated();

        return redirect()->route('familias-profesionales.show', $id)
            ->with('mensaje', "Familia profesional «{$datos['nombre']}» actualizada.");
    }
}
