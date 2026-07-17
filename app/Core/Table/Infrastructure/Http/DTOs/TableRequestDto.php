<?php

declare(strict_types=1);

namespace App\Core\Table\Infrastructure\Http\DTOs;

use Illuminate\Foundation\Http\FormRequest;

final class TableRequestDto extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'     => ['required', 'string', 'max:64'],
            'capacity' => ['required', 'integer', 'min:1'],
            'location' => ['required', 'string'],
            'active'   => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'The name of the table is required.',
            'capacity.min' => 'The capacity must be an integer greater than zero.',
            'location.required' => 'The location of the table is mandatory.',
        ];
    }
}
