<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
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
        $memberId = $this->route('member')->id;

        return [
            'nis' => ['nullable', 'string', "unique:members,nis,{$memberId}", 'max:50'],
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
            'nis.unique' => 'NIS sudah terdaftar',
            'phone.max' => 'Nomor telepon terlalu panjang',
            'address.max' => 'Alamat terlalu panjang',
        ];
    }
}
