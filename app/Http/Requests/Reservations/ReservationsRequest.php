<?php

namespace App\Http\Requests\Reservations;

use Illuminate\Foundation\Http\FormRequest;

class ReservationsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'hotel_name' => ['nullable'],
            'name' => ['nullable', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'regex:/^([0-9\s\-\+\(\)]*)$/', 'max:20'],
            'travel_date' => ['nullable', 'date', 'after:today'],
            'return_date' => ['nullable', 'date', 'after:travel_date'],
            'people' => ['nullable', 'min:1'],
            'message' => ['nullable'],
        ];
    }
}
