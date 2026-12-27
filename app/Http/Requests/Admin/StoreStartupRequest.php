<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStartupRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \App\Models\Startup::class) ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:startups,slug'],
            'founder' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(['Kuliner', 'Fashion', 'Teknologi', 'Jasa', 'Kerajinan'])],
            'product_name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'string', Rule::in(['Ide', 'Berjalan', 'Berkembang'])],
            'website' => ['nullable', 'url', 'max:255'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }
}
