<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TahunAjarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === 'admin'; 
    }

    public function rules(): array
    {
        $tahunAjarId = $this->route('tahun_ajar'); 

        return [
            'kode_tahun_ajar' => [
                'required',
                'string',
                'max:20',
                'unique:tahun_ajars,kode_tahun_ajar,' . ($tahunAjarId ? $tahunAjarId->id : 'NULL'), 
            ],
            'nama_tahun_ajar' => 'required|string|max:100',
        ];
    }
    

    public function messages(): array
    {
        return [
            'kode_tahun_ajar.required' => 'Kolom Kode Tahun Ajar wajib diisi.',
            'kode_tahun_ajar.unique' => 'Kode Tahun Ajar sudah digunakan.',
            'nama_tahun_ajar.required' => 'Kolom Nama Tahun Ajar wajib diisi.',
        ];
    }
}