<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookRequest extends FormRequest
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
        $bookId = $this->route('book')->id;

        return [
            'book_code' => ['required', 'string', "unique:books,book_code,{$bookId}", 'max:50'],
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'publisher' => ['required', 'string', 'max:255'],
            'publication_year' => ['required', 'integer', 'min:1000', 'max:' . date('Y')],
            'description' => ['nullable', 'string', 'max:1000'],
            'category' => ['nullable', 'string', 'max:100'],
            'stock' => ['required', 'integer', 'min:1'],
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'book_code.required' => 'Kode buku harus diisi',
            'book_code.unique' => 'Kode buku sudah ada',
            'title.required' => 'Judul buku harus diisi',
            'author.required' => 'Penulis harus diisi',
            'publisher.required' => 'Penerbit harus diisi',
            'publication_year.required' => 'Tahun terbit harus diisi',
            'publication_year.min' => 'Tahun terbit tidak valid',
            'stock.required' => 'Stok harus diisi',
            'stock.min' => 'Stok minimal 1',
        ];
    }
}
