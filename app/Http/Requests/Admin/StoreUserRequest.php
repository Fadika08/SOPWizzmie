<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [

            'employee_code' => [
                'required',
                'string',
                'max:50',
                'unique:users,employee_code',
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],

            'role' => [
                'required',
                Rule::in([
                    'admin',
                    'crew',
                ]),
            ],

            'store_id' => [
                'nullable',
                'required_if:role,crew',
                'exists:stores,id',
            ],

            'crew_division_id' => [
                'nullable',
                'required_if:role,crew',
                'exists:crew_divisions,id',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],

            'is_active' => [
                'nullable',
                'boolean',
            ],
        ];
    }
}
