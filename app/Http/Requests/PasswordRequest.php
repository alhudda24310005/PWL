<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PesanValidasi;
use Illuminate\Foundation\Http\FormRequest;

class PasswordRequest extends FormRequest
{
    use PesanValidasi { messages as pesanDasar; }

    public function rules(): array
    {
        return [
            'password_lama' => ['required', 'current_password'],
            'password'      => ['required', 'string', 'min:5', 'max:255', 'confirmed', 'different:password_lama'],
        ];
    }

    public function attributes(): array
    {
        return ['password_lama' => 'password lama', 'password' => 'password baru'];
    }

    public function messages(): array
    {
        return $this->pesanDasar() + ['different' => ':attribute harus berbeda dengan password lama.'];
    }
}