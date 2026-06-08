<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateInventoryRequest extends FormRequest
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
     * Menggunakan 'sometimes' agar field tidak wajib diisi saat update parsial.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // Ambil ID dari route untuk mengecualikan record saat ini dari unique check
        $inventoryId = $this->route('inventory');

        return [
            'item_name'     => 'sometimes|required|string|max:255',
            'quantity'      => 'sometimes|required|integer|min:0',
            'category'      => 'sometimes|required|string|max:100',
            'location'      => 'sometimes|required|string|max:255',
            'condition'     => 'sometimes|required|in:Baik,Rusak Ringan,Rusak Berat,Tidak Layak Pakai',
            'serial_number' => "nullable|string|max:100|unique:inventories,serial_number,{$inventoryId}",
            'purchase_date' => 'nullable|date|before_or_equal:today',
            'description'   => 'nullable|string|max:1000',
        ];
    }

    /**
     * Custom validation messages in Indonesian.
     */
    public function messages(): array
    {
        return [
            'item_name.required'      => 'Nama barang wajib diisi.',
            'item_name.string'        => 'Nama barang harus berupa teks.',
            'item_name.max'           => 'Nama barang maksimal 255 karakter.',
            'quantity.required'       => 'Jumlah barang wajib diisi.',
            'quantity.integer'        => 'Jumlah barang harus berupa angka bulat.',
            'quantity.min'            => 'Jumlah barang tidak boleh kurang dari 0.',
            'category.required'       => 'Kategori barang wajib diisi.',
            'category.string'         => 'Kategori harus berupa teks.',
            'category.max'            => 'Kategori maksimal 100 karakter.',
            'location.required'       => 'Lokasi barang wajib diisi.',
            'location.string'         => 'Lokasi harus berupa teks.',
            'location.max'            => 'Lokasi maksimal 255 karakter.',
            'condition.required'      => 'Kondisi barang wajib diisi.',
            'condition.in'            => 'Kondisi barang harus salah satu dari: Baik, Rusak Ringan, Rusak Berat, Tidak Layak Pakai.',
            'serial_number.string'    => 'Nomor seri harus berupa teks.',
            'serial_number.max'       => 'Nomor seri maksimal 100 karakter.',
            'serial_number.unique'    => 'Nomor seri sudah digunakan oleh barang lain.',
            'purchase_date.date'      => 'Tanggal pembelian harus berformat tanggal yang valid.',
            'purchase_date.before_or_equal' => 'Tanggal pembelian tidak boleh lebih dari hari ini.',
            'description.string'      => 'Deskripsi harus berupa teks.',
            'description.max'         => 'Deskripsi maksimal 1000 karakter.',
        ];
    }

    /**
     * Handle a failed validation attempt.
     * Override to always return JSON response.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi gagal. Periksa kembali data yang Anda kirimkan.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
