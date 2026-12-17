<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMixRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'in:audio,video'],
            'genre' => ['required', 'string', 'max:100'],
            'year' => ['required', 'integer', 'min:1950', 'max:2100'],
            'description' => ['nullable', 'string', 'max:3000'],
            'media_url' => ['nullable', 'string', 'max:2048'],
            'duration' => ['nullable', 'string', 'max:20'],
            'plays_count' => ['nullable', 'integer', 'min:0'],
            'is_featured' => ['boolean'],
            'released_at' => ['required', 'date'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'remove_cover' => ['boolean'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_featured' => $this->boolean('is_featured'),
            'remove_cover' => $this->boolean('remove_cover'),
        ]);
    }
}
