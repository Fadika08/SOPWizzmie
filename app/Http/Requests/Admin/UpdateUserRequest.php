<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRequest extends FormRequest
{
    /**
     * Menentukan apakah user berhak memperbarui akun.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Aturan validasi untuk memperbarui akun.
     */
    public function rules(): array
    {
        $user = $this->route('user');

        return [
            'employee_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('users', 'employee_code')->ignore($user),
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
                Rule::unique('users', 'email')->ignore($user),
            ],

            'role' => [
                'required',
                Rule::in(['admin', 'crew']),
            ],

            'store_id' => [
                'nullable',
                'integer',
                'exists:stores,id',
            ],

            'crew_division_id' => [
                'nullable',
                'integer',
                'exists:crew_divisions,id',
            ],

            'phone' => [
                'nullable',
                'string',
                'max:20',
            ],

            // Password boleh dikosongkan jika tidak ingin menggantinya.
            'password' => [
                'nullable',
                'string',
                'min:8',
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
