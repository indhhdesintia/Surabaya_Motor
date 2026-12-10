<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('master.categories.manage') ?? false;
    }

    public function messages(): array
{
    return [
        'name.required' => 'Nama kategori wajib diisi.',
        'name.max' => 'Nama kategori maksimal 100 karakter.',
        'name.unique' => 'Nama kategori sudah terdaftar.',
        'slug.max' => 'Slug kategori maksimal 120 karakter.',
        'slug.unique' => 'Slug kategori sudah digunakan.',
        'description.max' => 'Keterangan maksimal 255 karakter.',
    ];
}

    protected function prepareForValidation(): void
    {
        $name = trim((string) $this->input('name'));
        $slugInput = trim((string) $this->input('slug'));

        $this->merge([
            'name' => $name,
            'slug' => $slugInput !== '' ? Str::slug($slugInput) : Str::slug($name),
        ]);
    }
}