<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateTaskRequest extends FormRequest {
    public function rules(): array {
        return [
            'project_id' => ['sometimes','required','uuid','exists:projects,id'],
            'title' => ['sometimes','required','string','min:3','max:100'],
            'description' => ['nullable','string'],
            'status' => ['sometimes','required','in:pending,in_progress,done'],
            'priority' => ['sometimes','required','in:low,medium,high'],
            'due_date' => ['sometimes','required','date'],
        ];
    }
}
