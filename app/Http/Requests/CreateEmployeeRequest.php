<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateEmployeeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * @return array<string, ValidationRule|array|string>
     */
    public function rules(): array {
        return [
            'photo' => ['nullable', 'image', 'max:2048'],
            'first_name' => ['required', 'string', 'min:2'],
            'last_name' => ['required', 'string', 'min:2'],
            'email' => ['required', 'email:filter', 'unique:employees,email'],
            'phone_number' => ['nullable', 'string', 'max:10'],
            'position_id' => ['required', 'exists:positions,id'],
            'gender' => ['required'],
            'birth_date' => ['nullable'],
            'hire_date' => ['nullable'],
            /*'user_id' => ['required', 'exists:users,id'],*/
        ];
    }
}
