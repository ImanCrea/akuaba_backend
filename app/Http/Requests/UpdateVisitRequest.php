<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateVisitRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'min:2'],
            'last_name' => ['required', 'string', 'min:2'],
            'visit_reason' => ['required', 'string', 'min:2'],
            'phone_number' => ['required', 'string', 'max:10'],
            'identity_number' => ['required', 'string'],
            'identity_photo' => ['nullable', 'image', 'max:2048'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'visit_type_id' => ['required', 'exists:visit_types,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'employeeIds' => ['nullable', 'array'],
        ];
    }
}
