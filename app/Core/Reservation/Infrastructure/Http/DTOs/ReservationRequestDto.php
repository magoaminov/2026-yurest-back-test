<?php

declare(strict_types=1);

namespace App\Core\Reservation\Infrastructure\Http\DTOs;

use Illuminate\Foundation\Http\FormRequest;

final class ReservationRequestDto extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'table_uuid'      => ['required', 'string', 'max:64'],
            'customer_name' => ['required', 'string', 'max:64'],
            'date_time'     => ['required', 'date'],
            'guests'        => ['required', 'integer', 'min:1'],
            'notes'         => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'table_uuid.required' => 'The table of the reservation is required.',
            'customer_name.required' => 'The name of the customer is required.',
            'date_time.required' => 'The date and time of the reservation is mandatory.',
            'guests.min' => 'The guests must be an integer greater than zero.',
        ];
    }
}
