<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreContactMessageRequest extends FormRequest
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
            'city' => ['required', 'string', 'max:120'],
            'interest' => ['required', 'string', 'max:160'],
            'preferred_mode' => ['required', 'string', 'max:120'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'interest.required' => 'Please select your area of interest.',
            'preferred_mode.required' => 'Please choose a preferred mode of consultation.',
            'phone.required' => 'Please enter your mobile number.',
            'phone.regex' => 'Mobile number must be exactly 10 digits.',
            'city.required' => 'Please enter your city.',
        ];
    }
}
