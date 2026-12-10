<?php

namespace App\Http\Requests\MasterData;

use Illuminate\Foundation\Http\FormRequest;

class AdjustSparepartStockRequest extends FormRequest
{
  public function messages(): array
{
    return [
        'branch_id.required' => 'Cabang tujuan wajib dipilih.',
        'branch_id.exists' => 'Cabang yang dipilih tidak valid.',
        'mode.required' => 'Jenis penyesuaian stok wajib dipilih.',
        'mode.in' => 'Jenis penyesuaian stok tidak valid.',
        'quantity.required' => 'Jumlah stok wajib diisi.',
        'quantity.integer' => 'Jumlah stok harus berupa angka bulat.',
        'quantity.min' => 'Jumlah stok tidak boleh kurang dari 0.',
        'notes.max' => 'Catatan maksimal 255 karakter.',
    ];
}
}