<?php

namespace App\Http\Requests\Concerns;

/**
 * Pesan validasi berbahasa Indonesia yang dipakai bersama oleh semua Form Request
 * (Jobsheet 08). Pesan untuk min/max dibedakan antara teks, angka, dan file.
 */
trait PesanValidasi
{
    public function messages(): array
    {
        return [
            'required'       => ':attribute wajib diisi.',
            'string'         => ':attribute harus berupa teks.',
            'integer'        => ':attribute harus berupa bilangan bulat.',
            'numeric'        => ':attribute harus berupa angka.',
            'date'           => ':attribute harus berupa tanggal yang valid.',
            'before_or_equal'=> ':attribute tidak boleh melebihi waktu sekarang.',
            'unique'         => ':attribute sudah digunakan.',
            'exists'         => ':attribute yang dipilih tidak valid.',
            'distinct'       => ':attribute tidak boleh dipilih lebih dari sekali.',
            'gte'            => ['numeric' => ':attribute tidak boleh lebih kecil dari :value.'],
            'array'          => ':attribute harus berupa daftar.',
            'confirmed'      => 'konfirmasi :attribute tidak cocok.',
            'current_password' => 'password lama salah.',
            'image'          => ':attribute harus berupa gambar.',
            'mimes'          => ':attribute harus berupa file dengan tipe: :values.',
            'file'           => ':attribute harus berupa file.',
            'min' => [
                'string'  => ':attribute minimal :min karakter.',
                'numeric' => ':attribute minimal :min.',
                'array'   => ':attribute minimal berisi :min data.',
            ],
            'max' => [
                'string'  => ':attribute maksimal :max karakter.',
                'numeric' => ':attribute maksimal :max.',
                'file'    => 'ukuran :attribute maksimal :max KB.',
            ],
        ];
    }
}