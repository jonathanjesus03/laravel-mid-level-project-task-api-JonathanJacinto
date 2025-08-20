<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest {
    public function rules(): array {
        $id = $this->route('id');
        return [
            'name' => ['sometimes','required','string','min:3','max:100', Rule::unique('projects','name')->ignore($id,'id')],
            'description' => ['nullable','string'],
            'status' => ['sometimes','required','in:active,inactive'],
        ];
    }
}
