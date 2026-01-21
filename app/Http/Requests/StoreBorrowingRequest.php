<?php

namespace App\Http\Requests;

use App\Models\Book;
use App\Models\Member;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreBorrowingRequest extends FormRequest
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
            'user_id' => ['required', 'exists:users,id'],
            'book_id' => ['required', 'exists:books,id'],
            'borrow_date' => ['required', 'date', 'date_format:Y-m-d'],
            'due_date' => [
                'required',
                'date',
                'date_format:Y-m-d',
                'after_or_equal:borrow_date', // due_date >= borrow_date
            ],
            'return_date' => ['nullable', 'date', 'date_format:Y-m-d'],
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
            'user_id.required' => 'User harus dipilih',
            'user_id.exists' => 'User tidak ditemukan',
            'book_id.required' => 'Buku harus dipilih',
            'book_id.exists' => 'Buku tidak ditemukan',
            'borrow_date.required' => 'Tanggal pinjam harus diisi',
            'due_date.after_or_equal' => 'Tanggal kembali harus sama atau setelah tanggal pinjam',
            'processed_by.exists' => 'Petugas tidak ditemukan',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            // Contextual validation: Check Member eligibility
            if ($this->user_id) {
                $member = Member::where('user_id', $this->user_id)->first();
                if ($member && !$member->canBorrow()) {
                    $validator->errors()->add('user_id', 'Member tidak dapat meminjam (Status banned atau tidak aktif).');
                }
            }

            // Contextual validation: Check Book stock availability
            if ($this->book_id) {
                $book = Book::find($this->book_id);
                if ($book && $book->available_stock <= 0) {
                    $validator->errors()->add('book_id', 'Stok buku habis. Tidak tersedia untuk dipinjam.');
                }
            }
        });
    }
}
