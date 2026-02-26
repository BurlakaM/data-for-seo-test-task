<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SerpRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'keyword' => 'required|string|max:255',
            'site_name' => [
                'required',
                'string',
                'max:255',
                'regex:/^(?!:\/\/)([a-zA-Z0-9-]+\.)+[a-zA-Z]{2,}$/'
            ],
            'location_name' => 'required|string|max:100',
            'language_name' => 'required|string|max:15',
        ];
    }
}
