<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBranchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('master.branches.manage') ?? false;
    }

    public function messages(): array
{
    return [
        'code.required' => 'Kode cabang wajib diisi.',
        'code.max' => 'Kode cabang maksimal 20 karakter.',
        'code.unique' => 'Kode cabang sudah terdaftar.',
        'name.required' => 'Nama cabang wajib diisi.',
        'name.max' => 'Nama cabang maksimal 120 karakter.',
        'address.required' => 'Alamat cabang wajib diisi.',
        'address.max' => 'Alamat cabang maksimal 255 karakter.',
        'phone.max' => 'Nomor telepon maksimal 30 karakter.',
    ];
}

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim((string) $this->input('code'))),
            'is_active' => $this->boolean('is_active'),
        ]);
    }
}