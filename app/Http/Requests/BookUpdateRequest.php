<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'created_date' => ['nullable', 'date'],
            'author_id' => ['nullable', 'exists:authors,id'],
            'company_id' => ['nullable', 'exists:companies,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.string' => 'Название должно быть строкой.',
            'name.max' => 'Название не должно превышать 255 символов.',

            'description.string' => 'Описание должно быть текстом.',

            'created_date.date' => 'Дата создания должна быть корректной датой.',

            'author_id.exists' => 'Выбранный автор не существует.',

            'company_id.exists' => 'Выбранная компания не существует.',
        ];
    }
}
