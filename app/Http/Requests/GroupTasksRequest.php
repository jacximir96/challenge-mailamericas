<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class GroupTasksRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // se podría agregar lógica de autorización
    }

    public function rules(): array
    {
        return [
            'tareas' => ['required', 'array'],
            'tareas.*.titulo' => ['required', 'string', 'max:255'],
            'tareas.*.estado' => ['required', 'string', 'in:pendiente,completada,en_progreso'],
        ];
    }

    public function messages(): array
    {
        return [
            'tareas.required' => 'Debe enviar el listado de tareas',
            'tareas.*.titulo.required' => 'Cada tarea debe tener un título',
            'tareas.*.estado.in' => 'El estado debe ser pendiente, completada o en_progreso',
        ];
    }
}
