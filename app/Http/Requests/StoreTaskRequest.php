<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest {
    public function rules(): array {
        return [
            'project_id' => ['required','uuid','exists:projects,id'],
            'title' => ['required','string','min:3','max:100'],
            'description' => ['nullable','string'],
            'status' => ['required','in:pending,in_progress,done'],
            'priority' => ['required','in:low,medium,high'],
            'due_date' => ['required','date'],
        ];
    }
    public function messages(): array {
        return [
            'project_id.exists' => 'El proyecto no existe.',
            'status.in' => 'Status inválido.',
            'priority.in' => 'Prioridad inválida.',
        ];
    }
}
