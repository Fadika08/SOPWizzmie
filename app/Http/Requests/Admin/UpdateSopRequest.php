<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSopRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }


    public function rules(): array
    {
        $sop = $this->route('sop');

        return [

            /*
            |--------------------------------------------------------------------------
            | SOP CODE
            |--------------------------------------------------------------------------
            */

            'code' => [
                'required',
                'string',
                'max:50',

                Rule::unique(
                    'sops',
                    'code'
                )->ignore(
                    $sop->id
                ),
            ],


            /*
            |--------------------------------------------------------------------------
            | TITLE
            |--------------------------------------------------------------------------
            */

            'title' => [
                'required',
                'string',
                'max:255',
            ],


            /*
            |--------------------------------------------------------------------------
            | VERSION
            |--------------------------------------------------------------------------
            */

            'version' => [
                'required',
                'string',
                'max:30',
            ],


            /*
            |--------------------------------------------------------------------------
            | DESCRIPTION
            |--------------------------------------------------------------------------
            */

            'description' => [
                'nullable',
                'string',
            ],


            /*
            |--------------------------------------------------------------------------
            | THUMBNAIL
            |--------------------------------------------------------------------------
            */

            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],


            /*
            |--------------------------------------------------------------------------
            | STATUS
            |--------------------------------------------------------------------------
            */

            'status' => [
                'required',

                Rule::in([
                    'draft',
                    'published',
                ]),
            ],


            /*
            |--------------------------------------------------------------------------
            | AUDIENCE SCOPE
            |--------------------------------------------------------------------------
            */

            'audience_scope' => [
                'required',

                Rule::in([
                    'all',
                    'production',
                    'operational',
                    'custom',
                ]),
            ],


            /*
            |--------------------------------------------------------------------------
            | CUSTOM AUDIENCE
            |--------------------------------------------------------------------------
            |
            | Contoh:
            |
            | audiences[] = "1:1"
            | audiences[] = "1:2"
            |
            */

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


    public function messages(): array
    {
        return [

            'code.required' =>
                'Kode SOP wajib diisi.',

            'code.unique' =>
                'Kode SOP sudah digunakan.',

            'title.required' =>
                'Judul SOP wajib diisi.',

            'version.required' =>
                'Versi SOP wajib diisi.',

            'status.required' =>
                'Status SOP wajib dipilih.',

            'audience_scope.required' =>
                'Target audience wajib dipilih.',

            'audience_scope.in' =>
                'Target audience tidak valid.',

            'audiences.array' =>
                'Format audience tidak valid.',

            'audiences.*.regex' =>
                'Format target audience tidak valid.',

            'thumbnail.image' =>
                'Thumbnail harus berupa gambar.',

            'thumbnail.mimes' =>
                'Thumbnail harus JPG, JPEG, PNG atau WEBP.',

            'thumbnail.max' =>
                'Ukuran thumbnail maksimal 2 MB.',

        ];
    }
}
