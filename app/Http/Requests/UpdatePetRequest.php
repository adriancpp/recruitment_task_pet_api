<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'status' => ['nullable', 'string', 'in:available,pending,sold'],
            'category' => ['nullable', 'array'],
            'category.id' => ['nullable', 'integer'],
            'category.name' => ['nullable', 'string', 'max:255'],
            'tags' => ['nullable', 'array'],
            'tags.*.id' => ['nullable', 'integer'],
            'tags.*.name' => ['nullable', 'string', 'max:255'],
        ];
    }
}
