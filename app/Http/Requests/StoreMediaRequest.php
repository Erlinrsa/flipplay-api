<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        if ($this->isMethod('PATCH')) {
            return [
                'title' => ['sometimes', 'string', 'max:255', Rule::unique('media', 'title')->ignore($this->route('media'))],
                'type' => 'sometimes|in:movie,music',
                'year' => 'sometimes|integer|min:1800|max:2100',
                'genre' => 'sometimes|string|max:100',
                'creator' => 'sometimes|string|max:255',
            ];
        }

        return [
            'title' => 'required|string|max:255|unique:media,title',
            'type' => 'required|in:movie,music',
            'year' => 'required|integer|min:1800|max:2100',
            'genre' => 'required|string|max:100',
            'creator' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi',
            'title.unique' => 'Judul media sudah ada, tidak boleh duplikat',
            'type.required' => 'Jenis media wajib diisi',
            'type.in' => 'Jenis media harus movie atau music',
            'year.integer' => 'Tahun harus berupa angka',
            'genre.required' => 'Genre wajib diisi',
            'creator.required' => 'Sutradara atau artis wajib diisi',
        ];
    }
}