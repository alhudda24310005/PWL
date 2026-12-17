<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PesanValidasi;
use Illuminate\Foundation\Http\FormRequest;

class ImportRequest extends FormRequest
{
    use PesanValidasi;

    public function rules(): array
    {
        return [
            'file_import' => ['required', 'file', 'mimes:xlsx', 'max:1024'], // maksimal 1 MB
        ];
    }

    public function attributes(): array
    {
        return ['file_import' => 'file'];
    }
}
