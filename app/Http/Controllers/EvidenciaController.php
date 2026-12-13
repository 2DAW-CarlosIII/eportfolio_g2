<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Validator;
use App\Enums\EstadoValidacion;
use App\Http\Requests\EvidenciaRequest;
use App\Models\Evidencia;


class EvidenciaController extends Controller {


   

    public function index(Request $request): View
    {
        $consulta = Evidencia::query();

        if ($request->filled('estado')) {
            $consulta->where('estado_validacion', $request->input('estado'));
        }

        $evidencias = $consulta->get();

        return view('evidencias.index', ['evidencias' => $evidencias]);

    }

     public function show(int $id): View
    {
        
        $evidencia = Evidencia::findOrFail($id);
        return view('evidencias.show', ['id' => $id, 'evidencia' => $evidencia]);
    }

     public function create(): View
    {
        return view('evidencias.create');
    }

     public function edit(int $id): View
    {
        abort_unless(isset($this->evidencias[$id]), 404);

        $evidencia = Evidencia::findOrFail($id);

        return view('evidencias.edit', ['id' => $id, 'evidencia' => $evidencia]);
    }

    public function store(EvidenciaRequest $request){
        $validos = $request->validated();

        return redirect()->route('evidencias.index')->with('mensaje', 'Evidencia «' . $validos['descripcion'] . '» creada.');
    }

    public function update(EvidenciaRequest $request, int $id){
        abort_unless(isset($this->evidencias[$id]), 404);
        $validos = $request->validated();

        $evidencia = Evidencia::findOrFail($id);

        return redirect()->route('evidencias.show', ['id' => $id])->with('mensaje', 'Evidencia «' . $validos['descripcion'] . '» actualizada.');
    }
}
