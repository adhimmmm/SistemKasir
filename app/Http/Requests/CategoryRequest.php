<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => 'string|required|max:100|min:5',
        ];
    }

    public function messages() {
        return [
            'name.required' => 'Category wajib di isi',
        ];
    }
}
