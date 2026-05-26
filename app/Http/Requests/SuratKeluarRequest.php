<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SuratKeluarRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $id = $this->route('surat_keluar')?->id;

        return [
            'nomor_surat'   => 'required|string|unique:surat_keluar,nomor_surat,' . $id,
            'tanggal_surat' => 'required|date',
            'tujuan'        => 'required|string|max:255',
            'perihal'       => 'required|string|max:255',
            'keterangan'    => 'nullable|string',
            'status'        => 'required|in:draft,terkirim,selesai',
            'file_surat'    => 'nullable|file|mimes:pdf,docx,jpg,jpeg,png|max:10240',
        ];
    }

    public function messages(): array
    {
        return [
            'nomor_surat.required'   => 'Nomor surat wajib diisi.',
            'nomor_surat.unique'     => 'Nomor surat sudah ada.',
            'tanggal_surat.required' => 'Tanggal surat wajib diisi.',
            'tujuan.required'        => 'Tujuan wajib diisi.',
            'perihal.required'       => 'Perihal wajib diisi.',
            'file_surat.mimes'       => 'File harus PDF, DOCX, JPG, atau PNG.',
            'file_surat.max'         => 'Ukuran file maksimal 10MB.',
        ];
    }
}
