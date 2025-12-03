<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SiswaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $siswaId = $this->route('siswa')?->id;

        return [
            'nisn' => [
                'required',
                'string',
                'max:20',
                Rule::unique('siswas', 'nisn')->ignore($siswaId),
            ],
            'nama_lengkap' => 'required|string|max:255',
            'jenis_kelamin' => ['required', Rule::in(['laki-laki','perempuan'])],
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required|string',
            'jurusan_id' => 'required|exists:jurusans,id',
            'kelas_id' => 'required|exists:kelas,id', 
            'tahun_ajar_id' => 'required|exists:tahun_ajars,id',
        ];
    }

    public function messages(): array
    {
        return [
            'nisn.required' => 'NISN Wajib Diisi',
            'nisn.unique' => 'NISN Sudah Digunakan',
            'nama_lengkap.required' => 'Nama lengkap Wajib Diisi',
            'jenis_kelamin.required' => 'Jenis kelamin Wajib Dipilih',
            'tanggal_lahir.required' => 'Tanggal lahir Wajib Diisi',
            'alamat.required' => 'Alamat Wajib Diisi',
            'jurusan_id.required' => 'Jurusan Wajib Dipilih',
            'kelas_id.required' => 'Kelas Wajib Dipilih',
            'tahun_ajar_id.required' => 'Tahun Ajar Wajib Dipilih',
        ];
    }
}