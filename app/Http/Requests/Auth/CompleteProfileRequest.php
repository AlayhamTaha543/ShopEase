<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;

class CompleteProfileRequest extends FormRequest
{
    public function authorize(): bool

    {

        return true;
    }


    public function rules(): array

    {

        return [

            'first_name' => 'required|string|max:50',

            'last_name' => 'required|string|max:50',

            'phone_number' => 'nullable|unique:users,phone_number|regex:/^[0-9]{10,14}$/',

            'date_of_birth' => 'required|date|before:today',

            'address' => 'required|string|max:255',

            // 'city' => 'required|string|max:100',
            'profile_image' => 'nullable|image|max:2048', // 2MB max

        ];
    }
}
