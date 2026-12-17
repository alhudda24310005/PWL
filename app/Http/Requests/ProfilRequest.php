<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PesanValidasi;
use Illuminate\Foundation\Http\FormRequest;

// Jobsheet 08 Praktikum 6: ubah nama dan upload foto profil
class ProfilRequest extends FormRequest
{
    use PesanValidasi;

    public function rules(): array
    {
        return [
            'nama' => ['required', 'string', 'max:100'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function attributes(): array
    {
        return ['nama' => 'nama', 'foto' => 'foto'];
    }
}