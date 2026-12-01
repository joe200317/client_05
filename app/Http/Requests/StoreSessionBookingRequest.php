<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSessionBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:140'],
            'email' => ['required', 'string', 'email', 'max:160'],
            'phone' => ['required', 'string', 'regex:/^[0-9]{10}$/'],
            'program' => ['required', 'string', 'max:160'],
            'preferred_date' => ['required', 'date', 'after_or_equal:today'],
            'timing' => ['required', 'string', 'max:160'],
            'consultation_mode' => ['required', 'string', 'max:80'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Mobile number must be exactly 10 digits.',
            'preferred_date.after_or_equal' => 'Preferred date must be today or a future date.',
            'consultation_mode.required' => 'Please choose online or in-person consultation.',
        ];
    }
}
