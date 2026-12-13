<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Http\Requests\CicloFormativoRequest;
use App\Models\CicloFormativo;
use App\Models\FamiliaProfesional;

class CicloFormativoController extends Controller
{
    //INDEX
    public function index(Request $request)
    {
        $consulta = CicloFormativo::orderBy('nombre');

        if ($request->filled('grado')) {
            $consulta->where('grado', $request->input('grado'));
        }

        return view('ciclos-formativos.index', ['ciclosFormativos' => $consulta->get()]);
    }

    //SHOW
    public function show(int $id)
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);
        //Busca la familia profesional asociada al ciclo formativo para poder mostrar el código de la familia profesional
        $familiaProfesional = FamiliaProfesional::find($cicloFormativo->familia_profesional_id);

        return view('ciclos-formativos.show', [
            'cicloFormativo' => $cicloFormativo,
            'id' => $cicloFormativo->id,
            'familiaProfesional' => $familiaProfesional,
        ]);
    }

    //CREATE
    public function create()
    {
        return view('ciclos-formativos.create');
    }

    //EDIT
    public function edit(int $id)
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);
        //Busca la familia profesional asociada al ciclo formativo para poder mostrar el código de la familia profesional
        $familiaProfesional = FamiliaProfesional::find($cicloFormativo->familia_profesional_id);

        return view('ciclos-formativos.edit', [
            'cicloFormativo' => $cicloFormativo,
            'id' => $cicloFormativo->id,
            'familiaProfesional' => $familiaProfesional,
        ]);
    }
    
    //STORE
    public function store(CicloFormativoRequest $request)
    {
        $datos = $request->validated();
        return redirect()->route('ciclos-formativos.index')
        ->with('mensaje', "Ciclo formativo «" . $datos['nombre'] . "» creado.");
    }

    //UPDATE
    public function update(CicloFormativoRequest $request, int $id)
    {
        $cicloFormativo = CicloFormativo::findOrFail($id);
        //Creamos un array con los datos validados del request
        $datos = $request->validated();
        //Cambia los datos de ese array con los datos validados del request, todavia no guardados en la base de datos
        $this->ciclosFormativos[$id] = $datos;
        return redirect()->route('ciclos-formativos.show', ['id' => $cicloFormativo->id])
        ->with('mensaje', "Ciclo formativo «" . $datos['nombre'] . "» actualizado.");
    }
    
}
