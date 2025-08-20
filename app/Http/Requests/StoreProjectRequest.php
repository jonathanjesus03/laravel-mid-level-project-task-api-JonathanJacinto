<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest {
    public function rules(): array {
        return [
            'name' => ['required','string','min:3','max:100','unique:projects,name'],
            'description' => ['nullable','string'],
            'status' => ['required','in:active,inactive'],
        ];
    }
    public function messages(): array {
        return [
            'name.required' => 'El nombre es obligatorio.',
            'name.unique' => 'Ya existe un proyecto con ese nombre.',
            'status.in' => 'Status debe ser active o inactive.',
        ];
    }
}