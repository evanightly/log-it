<?php

namespace App\Http\Requests\Settings;

use App\Support\RoleEnum;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class DriveTokenExchangeRequest extends FormRequest {
    public function authorize(): bool {
        $user = Auth::user();

        return $user !== null && $user->role === RoleEnum::SuperAdmin->value;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            'code' => ['required', 'string', 'min:6', 'max:255'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array {
        return [
            'code.required' => 'Please provide the verification code from Google.',
            'code.string' => 'The verification code must be text.',
            'code.min' => 'The verification code looks too short.',
            'code.max' => 'The verification code is too long.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array {
        return [
            'code' => 'verification code',
        ];
    }
}
