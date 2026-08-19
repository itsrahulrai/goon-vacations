<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'type' => ['required', 'in:package,cruise'],
            'slug' => ['required', 'string'],
            'customer_name' => ['required', 'string', 'max:150'],
            'customer_email' => ['required', 'email', 'max:180'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'travel_date' => ['required', 'date', 'after_or_equal:today'],
            'adults' => ['required', 'integer', 'min:1', 'max:50'],
            'children' => ['nullable', 'integer', 'min:0', 'max:50'],
            'infants' => ['nullable', 'integer', 'min:0', 'max:20'],
            'rooms' => ['required', 'integer', 'min:1', 'max:30'],
            'special_request' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return ['travel_date.after_or_equal' => 'Travel date cannot be in the past.'];
    }
}
