<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LaporanUpdateRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'user_user_id' => 'required|integer',  // Mengubah 'int' menjadi 'integer'
            'tanggal_laporan' => 'required|date',
            'judul' => 'required|string|max:255',
            'gambar_laporan' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'isi_laporan' => 'required'  // Mengubah 'text' menjadi 'string'
        ];
    }
}
