<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class ModuloFormativoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo_ciclo' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9\_-]+$/i'],
            'nombre' => ['required', 'string', 'max:255'],
            'codigo' => ['required', 'string', 'max:50', 'regex:/^[A-Z0-9\_-]+$/i'],
            'horas_totales' => ['required', 'integer', 'min:1', 'max:2000'],
            'curso_escolar' => ['nullable', 'in:PRIMERO,SEGUNDO'],
            'centro' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'codigo_ciclo.required' => 'El código del ciclo formativo es obligatorio.',
            'codigo_ciclo.string' => 'El código del ciclo formativo debe ser texto.',
            'codigo_ciclo.max' => 'El código del ciclo formativo no puede superar los 50 caracteres.',
            'codigo_ciclo.regex' => 'El código del ciclo formativo solo puede contener letras, números, guiones y guiones bajos.',
            'nombre.required' => 'El nombre es obligatorio.',
            'nombre.string' => 'El nombre debe ser texto.',
            'nombre.max' => 'El nombre no puede superar los 255 caracteres.',
            'codigo.required' => 'El código es obligatorio.',
            'codigo.string' => 'El código debe ser texto.',
            'codigo.max' => 'El código no puede superar los 50 caracteres.',
            'codigo.regex' => 'El código solo puede contener letras, números, guiones y guiones bajos.',
            'horas_totales.required' => 'Las horas totales son obligatorias.',
            'horas_totales.integer' => 'Las horas totales deben ser un número entero.',
            'horas_totales.min' => 'Las horas totales deben ser como mínimo 1.',
            'horas_totales.max' => 'Las horas totales no pueden superar 2000.',
            'curso_escolar.in' => 'El curso debe ser PRIMERO o SEGUNDO.',
            'centro.string' => 'El centro debe ser texto.',
            'centro.max' => 'El centro no puede superar los 255 caracteres.',
            'descripcion.string' => 'La descripción debe ser texto.',
        ];
    }
}
