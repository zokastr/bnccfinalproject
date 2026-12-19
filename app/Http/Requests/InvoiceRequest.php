<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'shipping_address' => ['required', 'string', 'min:10', 'max:100'],
            'postal_code' => ['required', 'string', 'digits:5'],
            'quantities' => ['nullable', 'array'],
            'quantities.*' => ['integer', 'min:0', 'max:100000'],
        ];
    }

    public function attributes()
    {
        return [
            'shipping_address' => 'Alamat Pengiriman',
            'postal_code' => 'Kode Pos',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'shipping_address.min' => 'Alamat Pengiriman minimal 10 huruf.',
            'shipping_address.max' => 'Alamat Pengiriman maksimal 100 huruf.',
            'postal_code.digits' => 'Kode Pos harus 5 digit angka.',
            'quantities.*.integer' => 'Kuantitas harus berupa angka.',
            'quantities.*.min' => 'Kuantitas tidak boleh negatif.',
        ];
    }
}
