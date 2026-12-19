<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize()
    {
        return true; // akses dibatasi oleh middleware "admin"
    }

    public function rules()
    {
        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'min:5', 'max:80'],
            'price' => ['required', 'integer', 'min:0', 'max:2000000000'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes()
    {
        return [
            'category_id' => 'Kategori Barang',
            'name' => 'Nama Barang',
            'price' => 'Harga Barang',
            'stock' => 'Jumlah Barang',
            'photo' => 'Foto Barang',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'category_id.exists' => 'Kategori Barang tidak valid.',
            'name.min' => 'Nama Barang minimal 5 huruf.',
            'name.max' => 'Nama Barang maksimal 80 huruf.',
            'price.integer' => 'Harga Barang harus berupa angka.',
            'price.min' => 'Harga Barang tidak boleh negatif.',
            'stock.integer' => 'Jumlah Barang harus menggunakan angka.',
            'stock.min' => 'Jumlah Barang tidak boleh negatif.',
            'photo.image' => 'Foto Barang harus berupa gambar.',
            'photo.mimes' => 'Foto Barang harus berformat jpg, jpeg, png, atau webp.',
            'photo.max' => 'Ukuran Foto Barang maksimal 2 MB.',
        ];
    }
}
