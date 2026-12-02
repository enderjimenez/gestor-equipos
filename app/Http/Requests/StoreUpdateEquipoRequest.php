<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUpdateEquipoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('equipo')?->id;

        return [
            'nombre' => ['required', 'string', 'max:120'],
            'codigo' => [
                'required', 'string', 'max:40',
                Rule::unique('equipos', 'codigo')->ignore($id),
            ],
            'serial' => [
                'required', 'string', 'max:60',
                Rule::unique('equipos', 'serial')->ignore($id),
            ],
            'ubicacion' => ['nullable', 'string', 'max:120'],
        ];
    }

    public function messages(): array
    {
        return [
            'nombre.required' => 'El nombre del equipo es obligatorio.',
            'codigo.required' => 'El código de inventario es obligatorio.',
            'codigo.unique' => 'Ese código ya está registrado.',
            'serial.required' => 'El número de serial es obligatorio.',
            'serial.unique' => 'Ese número de serial ya existe.',
        ];
    }
}