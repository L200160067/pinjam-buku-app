<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMemberRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->hasRole('admin');
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'user_id' => ['required', 'exists:users,id', 'unique:members,user_id'],
            'nis' => ['nullable', 'string', 'unique:members,nis', 'max:50'],
            'class' => ['nullable', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'user_id.required' => 'User harus dipilih',
            'user_id.exists' => 'User tidak ditemukan',
            'user_id.unique' => 'User sudah memiliki data member',
            'nis.unique' => 'NIS sudah terdaftar',
            'phone.max' => 'Nomor telepon terlalu panjang',
            'address.max' => 'Alamat terlalu panjang',
        ];
    }
}
