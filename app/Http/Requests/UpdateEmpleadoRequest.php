<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmpleadoRequest extends FormRequest
{
    /**
     * Indica si el usuario está autorizado
     * para realizar esta solicitud.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Reglas de validación para modificar un empleado.
     */
    public function rules(): array
    {
        $empleado = $this->route('empleado');

        return [
            'codigo' => [
                'required',
                'string',
                'max:20',
                'regex:/^[A-Za-z0-9-]+$/',

                Rule::unique('empleados', 'codigo')
                    ->ignore($empleado),
            ],

            'nombres' => [
                'required',
                'string',
                'min:2',
                'max:60',
                "regex:/^[\pL\s'-]+$/u",
            ],

            'apellidos' => [
                'required',
                'string',
                'min:2',
                'max:60',
                "regex:/^[\pL\s'-]+$/u",
            ],

            'direccion' => [
                'nullable',
                'string',
                'max:100',
            ],

            'telefono' => [
                'nullable',
                'digits:8',
            ],

            'fecha_nacimiento' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'id_puesto' => [
                'required',
                'integer',
                'exists:puestos,id',
            ],
        ];
    }

    /**
     * Mensajes personalizados.
     */
    public function messages(): array
    {
        return [
            'codigo.required' =>
                'El código del empleado es obligatorio.',

            'codigo.max' =>
                'El código no puede tener más de 20 caracteres.',

            'codigo.regex' =>
                'El código solo puede contener letras, números y guiones.',

            'codigo.unique' =>
                'El código ingresado ya existe.',


            'nombres.required' =>
                'Los nombres son obligatorios.',

            'nombres.min' =>
                'Los nombres deben tener al menos 2 caracteres.',

            'nombres.max' =>
                'Los nombres no pueden superar los 60 caracteres.',

            'nombres.regex' =>
                'Los nombres contienen caracteres no permitidos.',


            'apellidos.required' =>
                'Los apellidos son obligatorios.',

            'apellidos.min' =>
                'Los apellidos deben tener al menos 2 caracteres.',

            'apellidos.max' =>
                'Los apellidos no pueden superar los 60 caracteres.',

            'apellidos.regex' =>
                'Los apellidos contienen caracteres no permitidos.',


            'direccion.max' =>
                'La dirección no puede superar los 100 caracteres.',


            'telefono.digits' =>
                'El teléfono debe contener exactamente 8 números.',


            'fecha_nacimiento.required' =>
                'La fecha de nacimiento es obligatoria.',

            'fecha_nacimiento.date' =>
                'La fecha de nacimiento no es válida.',

            'fecha_nacimiento.before_or_equal' =>
                'La fecha de nacimiento no puede ser futura.',


            'id_puesto.required' =>
                'Debe seleccionar un puesto.',

            'id_puesto.integer' =>
                'El puesto seleccionado no es válido.',

            'id_puesto.exists' =>
                'El puesto seleccionado no existe.',
        ];
    }
}