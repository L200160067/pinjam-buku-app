<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBorrowingRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $borrowing = $this->route('borrowing');

        return [
            'return_date' => [
                'required',
                'date',
                'date_format:Y-m-d',
                'after_or_equal:' . $borrowing->borrow_date->format('Y-m-d'), // return_date >= borrow_date
                'before_or_equal:today', // return_date <= today
            ],
            'status' => [
                'required',
                'in:borrowed,returned,lost,damaged',
            ],
            'fine_amount' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
            'processed_by' => ['nullable', 'exists:users,id'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'return_date.required' => 'Tanggal kembali harus diisi',
            'return_date.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal pinjam',
            'return_date.before_or_equal' => 'Tanggal kembali tidak bisa melebihi hari ini',
            'status.required' => 'Status harus dipilih',
            'status.in' => 'Status tidak valid',
            'fine_amount.min' => 'Denda tidak bisa negatif',
        ];
    }
}
