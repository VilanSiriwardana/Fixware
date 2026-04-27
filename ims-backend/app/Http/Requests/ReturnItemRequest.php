<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReturnItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'borrow_id' => $this->route('id'),
        ]);
    }

    public function rules(): array
    {
        return [
            'borrow_id' => ['required', 'integer', 'exists:borrow_records,id'],
        ];
    }
}
