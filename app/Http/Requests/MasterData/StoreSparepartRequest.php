<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;

class StoreSparepartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('master.spareparts.manage') ?? false;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'string', 'max:50', 'unique:spareparts,sku'],
            'name' => ['required', 'string', 'max:150'],
            'unit' => ['required', 'string', 'max:30'],
            'cost_price' => ['required', 'integer', 'min:0'],
            'selling_price' => ['required', 'integer', 'min:0'],
            'install_fee' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string', 'max:500'],
            'branch_stocks' => ['nullable', 'array'],
            'branch_stocks.*' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori sparepart wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak valid.',
            'sku.required' => 'SKU wajib diisi.',
            'sku.max' => 'SKU maksimal 50 karakter.',
            'sku.unique' => 'SKU sudah terdaftar, gunakan kode lain.',
            'name.required' => 'Nama sparepart wajib diisi.',
            'name.max' => 'Nama sparepart maksimal 150 karakter.',
            'unit.required' => 'Satuan barang wajib diisi.',
            'unit.max' => 'Satuan barang maksimal 30 karakter.',
            'cost_price.required' => 'Harga modal wajib diisi.',
            'cost_price.integer' => 'Harga modal harus berupa angka bulat.',
            'cost_price.min' => 'Harga modal tidak boleh kurang dari 0.',
            'selling_price.required' => 'Harga jual wajib diisi.',
            'selling_price.integer' => 'Harga jual harus berupa angka bulat.',
            'selling_price.min' => 'Harga jual tidak boleh kurang dari 0.',
            'install_fee.required' => 'Ongkos pasang wajib diisi.',
            'install_fee.integer' => 'Ongkos pasang harus berupa angka bulat.',
            'install_fee.min' => 'Ongkos pasang tidak boleh kurang dari 0.',
            'description.max' => 'Keterangan maksimal 500 karakter.',
            'branch_stocks.*.integer' => 'Stok awal cabang harus berupa angka bulat.',
            'branch_stocks.*.min' => 'Stok awal cabang tidak boleh kurang dari 0.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'sku' => strtoupper(trim((string) $this->input('sku'))),
        ]);
    }
}