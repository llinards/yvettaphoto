<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PostRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string'],
            'photos' => [Rule::requiredIf($this->isMethod('POST')), 'array'],
            'photos.*' => ['string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Nav ievadīts virsraksts!',
            'title.max' => 'Virsrakts ir pārāk garš! Maksimālais simbolu skaits ir 100.',
            'body.required' => 'Nav ievadīts teksts!',
            'photos.required' => 'Nav pievienotas bildes!',
        ];
    }
}
