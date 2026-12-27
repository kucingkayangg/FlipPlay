<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PATCH') || $this->isMethod('PUT');
        $media = $this->route('media');
        $titleRule = Rule::unique('media', 'title');
        if ($media) { $titleRule->ignore($media->id); }
        $required = $isUpdate ? ['sometimes', 'required'] : ['required'];
        return [
            'thumbnail' => ['sometimes', 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'title' => [...$required, 'string', 'max:255', $titleRule],
            'type' => [...$required, 'string', Rule::in(['Anime', 'Movie', 'Drama', 'Manga', 'Light Novel'])],
            'genre' => [...$required, 'string', 'max:120'],
            'synopsis' => [...$required, 'string'],
            'rating' => [...$required, 'numeric', 'between:0,10'],
            'extra_value' => [...$required, 'integer', 'between:1,4294967295'],
        ];
    }
    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi.',
            'title.unique' => 'Judul media sudah terdaftar.',
            'rating.between' => 'Rating harus berada pada rentang 0 sampai 10.',
            'extra_value.between' => 'Jumlah episode/durasi/season/chapter/volume harus antara 1 dan 4294967295.',
        ];
    }
}
