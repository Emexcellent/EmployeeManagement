<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class EmpleadoRequest extends FormRequest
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
        $email = Rule::unique('empleados', 'email');

        if ($this->route('empleado')) {
            $email->ignore($this->route('empleado'));
        }
        
            return[
                'nombre' => 'required|string|max:255',
                'primer_apellido' => 'required|string|max:255',
                'segundo_apellido' => 'required|string|max:255',
                'email' => 'required|email|max:255|unique:empleados,email',                
                'IDcargo' => 'required|integer|exists:cargos,IDcargo',
                'IDnivel' => 'required|integer|exists:niveles,IDnivel',
                'fecha_contratacion' => 'required|date_format:Y-m-d',
                'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            ];
    }

    public function messages(): array{
        return[
            'required' => 'Este campo es obligatorio.',
            'string' => 'El campo debe ser texto.',
            'integer' => 'Selecciona una opción válida.',
            'email.email' => 'Ingresa un correo válido.',
            'email.unique' => 'Este correo ya está registrado.',
            'max' => 'El valor supera la longitud permitida.',
            'IDcargo.exists' => 'El cargo seleccionado no existe.',
            'IDnivel.exists' => 'El nivel seleccionado no existe.',
            'fecha_contratacion.date_format' => 'Ingresa una fecha válida.',
            'foto.image' => 'El archivo debe ser una imagen.',
            'foto.mimes' => 'Solo se permiten imágenes JPG, PNG y WEBP.',
            'foto.max' => 'La imagen no debe superar los 2 MB.',
        ];
    }
}
