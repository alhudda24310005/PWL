<?php

namespace App\Http\Requests;

use App\Http\Requests\Concerns\PesanValidasi;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BarangRequest extends FormRequest
{
    use PesanValidasi { messages as pesanDasar; }

    public function authorize(): bool
    {
        return $this->user()?->hasRole('ADM', 'MNG') ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('id');

        return [
            'kategori_id' => ['required', 'integer', 'exists:m_kategori,kategori_id'],
            'barang_kode' => ['required', 'string', 'min:3', 'max:10',
                              Rule::unique('m_barang', 'barang_kode')->ignore($id, 'barang_id')],
            'barang_nama' => ['required', 'string', 'max:100'],
            'harga_beli'  => ['required', 'integer', 'min:0'],
            'harga_jual'  => ['required', 'integer', 'gte:harga_beli'],
        ];
    }

    public function attributes(): array
    {
        return [
            'kategori_id' => 'kategori',
            'barang_kode' => 'kode barang',
            'barang_nama' => 'nama barang',
            'harga_beli'  => 'harga beli',
            'harga_jual'  => 'harga jual',
        ];
    }

    public function messages(): array
    {
        return $this->pesanDasar() + [
            'harga_jual.gte' => 'harga jual tidak boleh lebih kecil dari harga beli.',
        ];
    }
}
