<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $post = $this->route('post');

        return [
            'title' => [
                'required',
                'string',
                'min:3',
                'max:150',
                Rule::unique('posts', 'title')->ignore($post),
            ],
            'author' => 'required|string|min:2|max:100',
            'content' => 'required|string|min:10|max:5000',
        ];
    }
}