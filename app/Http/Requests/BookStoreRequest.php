<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'created_date' => ['required', 'date'],
            'author_id' => ['required', 'exists:authors,id'],
            'company_id' => ['required', 'exists:companies,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Название книги обязательно для заполнения.',
            'name.string' => 'Название должно быть строкой.',
            'name.max' => 'Название не должно превышать 255 символов.',

            'description.required' => 'Описание книги обязательно для заполнения.',
            'description.string' => 'Описание должно быть текстом.',

            'created_date.required' => 'Дата создания обязательна для заполнения.',
            'created_date.date' => 'Дата создания должна быть корректной датой.',

            'author_id.required' => 'Автор обязателен для выбора.',
            'author_id.exists' => 'Выбранный автор не существует.',

            'company_id.required' => 'Компания обязательна для выбора.',
            'company_id.exists' => 'Выбранная компания не существует.',
        ];
    }
}
