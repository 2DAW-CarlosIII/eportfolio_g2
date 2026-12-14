<?php

namespace App\Http\Controllers;

use App\Http\Requests\ModuloFormativoRequest;
use App\Models\CicloFormativo;
use App\Models\ModuloFormativo;
use Illuminate\View\View;

class ModuloFormativoController extends Controller
{
    public function index(): View
    {
        $consulta = ModuloFormativo::query();

        if (request()->filled('curso')) {
            $consulta->where('curso_escolar', request('curso'));
        }

        $modulosFormativos = $consulta->get();
        $modulosFormativos->each(function ($moduloFormativo) {
            $cicloFormativo = CicloFormativo::find($moduloFormativo->ciclo_formativo_id);
            $moduloFormativo->codigo_ciclo = $cicloFormativo?->codigo;
        });

        return view('modulos-formativos.index', [
            'modulosFormativos' => $modulosFormativos,
            'totalModulos' => $modulosFormativos->count(),
            'totalHoras' => $modulosFormativos->sum('horas_totales'),
            'curso' => request('curso'),
        ]);
    }

    public function show(string $id): View
    {
        $moduloFormativo = ModuloFormativo::findOrFail($id);
        $cicloFormativo = CicloFormativo::find($moduloFormativo->ciclo_formativo_id);

        return view('modulos-formativos.show', [
            'moduloFormativo' => $moduloFormativo,
            'codigoCiclo' => $cicloFormativo?->codigo,
            'id' => $id,
        ]);
    }

    public function create(): View
    {
        return view('modulos-formativos.create');
    }

    public function store(ModuloFormativoRequest $request)
    {
        $datos = $request->validated();
        $cicloFormativo = CicloFormativo::where('codigo', $datos['codigo_ciclo'])->firstOrFail();

        ModuloFormativo::create([
            'ciclo_formativo_id' => $cicloFormativo->id,
            'codigo' => $datos['codigo'],
            'nombre' => $datos['nombre'],
            'horas_totales' => $datos['horas_totales'],
            'curso_escolar' => $datos['curso_escolar'] ?? null,
        ]);

        return redirect()->route('modulos-formativos.index')
            ->with('mensaje', 'Módulo formativo «' . $datos['nombre'] . '» creado.');
    }

    public function edit(string $id): View
    {
        $moduloFormativo = ModuloFormativo::findOrFail($id);
        $cicloFormativo = CicloFormativo::find($moduloFormativo->ciclo_formativo_id);

        return view('modulos-formativos.edit', [
            'moduloFormativo' => $moduloFormativo,
            'codigoCiclo' => $cicloFormativo?->codigo,
            'id' => $id,
        ]);
    }

    public function update(ModuloFormativoRequest $request, string $id)
    {
        $moduloFormativo = ModuloFormativo::findOrFail($id);

        // La actualización todavía no está implementada.
        return redirect()->route('modulos-formativos.show', $moduloFormativo->id)
            ->with('mensaje', 'Módulo formativo «' . $request->validated('nombre') . '» actualizado.');
    }
}