<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    protected function prepareForValidation()
    {
        if (is_string($this->email)) {
            $this->merge(['email' => strtolower(trim($this->email))]);
        }
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'min:3', 'max:40'],
            'email' => ['required', 'string', 'email', 'regex:/^[A-Za-z0-9._%+\-]+@gmail\.com$/i', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'max:12'],
            'phone' => ['required', 'string', 'regex:/^08[0-9]{8,12}$/'],
        ];
    }

    public function attributes()
    {
        return [
            'name' => 'Nama Lengkap',
            'email' => 'Email',
            'password' => 'Password',
            'phone' => 'Nomor Handphone',
        ];
    }

    public function messages()
    {
        return [
            'required' => ':attribute wajib diisi.',
            'name.min' => 'Nama Lengkap minimal 3 huruf.',
            'name.max' => 'Nama Lengkap maksimal 40 huruf.',
            'email.email' => 'Format Email tidak valid.',
            'email.regex' => 'Email harus menggunakan @gmail.com.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.min' => 'Password minimal 6 huruf.',
            'password.max' => 'Password maksimal 12 huruf.',
            'phone.regex' => 'Nomor Handphone harus diawali 08 dan hanya berisi angka (10-14 digit).',
        ];
    }
}
