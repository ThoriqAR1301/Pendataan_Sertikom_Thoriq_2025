<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateJurusanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $jurusanId = $this->route('jurusan')->id;

        return [
            'kode_jurusan' => 'required|string|max:10|unique:jurusans,kode_jurusan,' . $jurusanId,
            'nama_jurusan' => 'required|string|max:100',
        ];
    }
    
    public function messages(): array
    {
        return [
            'kode_jurusan.unique' => 'Kode Jurusan sudah digunakan oleh data lain.',
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
        ];
    }
}