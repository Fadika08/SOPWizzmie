<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        return [

            'code' => [
                'required',
                'string',
                'max:50',
                'unique:sops,code',
            ],

            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'version' => [
                'required',
                'string',
                'max:30',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    'draft',
                    'published',
                ]),
            ],

            'audience_scope' => [
                'required',

                Rule::in([
                    'all',
                    'production',
                    'operational',
                    'custom',
                ]),
            ],

            'audiences' => [
                'nullable',
                'array',
            ],

            'audiences.*' => [
                'string',
                'regex:/^\d+:\d+$/',
            ],

        ];
    }
}
