<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterUserRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'phone_number' => 'nullable|string|max:15',
            'password' => 'required|min:8',
            'accepted_terms' => 'required|boolean',
            'citizenship' => 'required|string|max:255',
            'national_id' => 'required|integer|unique:users,national_id',
            'kra_pin' => 'required|string|unique:users,kra_pin|max:11',
        ];
    }
}
