<?php

namespace App\Http\Requests;

use Illuminate\Validation\Rule;
use App\Enums\EstadoValidacion;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class EvidenciaRequest extends FormRequest
{

    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [
            'estudiante_id' => ['required', 'integer', 'min:1'],
            'tarea_id' => ['required', 'integer', 'min:1'],
            'url' => ['url', 'required', 'max:2048'],
            'descripcion' => ['required', 'string'],
            'estado_validacion' => ['required', 'string', Rule::enum(EstadoValidacion::class)],
        ];
    }

    public function messages(): array
    {
        return [
        'estudiante_id.required' => 'El campo estudiante_id es obligatorio.',
        'estudiante_id.integer' => 'El campo estudiante_id debe ser un número entero.',
        'estudiante_id.min' => 'El campo estudiante_id debe ser un número entero mayor o igual a 1.',

        'tarea_id.required' => 'El campo tarea_id es obligatorio.',
        'tarea_id.integer' => 'El campo tarea_id debe ser un número entero.',
        'tarea_id.min' => 'El campo tarea_id debe ser un número entero mayor o igual a 1.',

        'url.required' => 'El campo url es obligatorio.',
        'url.string' => 'El campo url debe ser una cadena de texto.',
        'url.url' => 'La dirección de la evidencia no es una URL válida.',
        'url.max' => 'El campo url no puede tener más de 2048 caracteres.',

        'descripcion.required' => 'El campo descripcion es obligatorio.',
        'descripcion.string' => 'El campo descripcion debe ser una cadena de texto.',

        'estado_validacion.required' => 'El campo estado de validación es obligatorio.',
        'estado_validacion.string' => 'El campo estado de validación debe ser una cadena de texto.',
        'estado_validacion.enum' => 'El estado de validación debe ser pendiente, validada, rechazada o asignada.',
    ];
    }
}
