<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'level_id' => ['required', 'integer', 'exists:m_level,level_id'],
            'username' => ['required', 'string', 'min:3', 'max:20',
                           Rule::unique('m_user', 'username')->ignore($id, 'user_id')],
            'nama'     => ['required', 'string', 'max:100'],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:5', 'max:255'],
        ];
    }

    public function attributes(): array
    {
        return [
            'level_id' => 'level',
            'username' => 'username',
            'nama'     => 'nama',
            'password' => 'password',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka.',
            'min'      => ':attribute minimal :min karakter.',
            'max'      => ':attribute maksimal :max karakter.',
            'unique'   => ':attribute sudah digunakan.',
            'exists'   => ':attribute yang dipilih tidak valid.',
        ];
    }
}