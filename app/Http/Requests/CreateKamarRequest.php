<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateKamarRequest extends FormRequest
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
            'nama'        => 'required|string|max:255',
            'harga'       => 'required|numeric|min:0',
            'kode_kamar'  => 'required|string|max:4',
            'fasilitas'   => 'required|string',
            'gambar_kamar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }
}
