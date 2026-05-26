<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BeritaStoreRequest extends FormRequest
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
            'judul_berita' => 'required',
            'gambar',
            'konten_lengkap' => 'required'
        ];
    }

    public function createBerita()
    {
        $berita = new berita();
        $berita->title = $this->input('judul_berita');
        $berita->body = $this->input('konten_lengkap');
        $berita->save();

        return $berita;
    }
}
