<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'sometimes|string|max:100',
            'age' => 'sometimes|integer|min:18',
            'gender' => 'sometimes|in:male,female,nonbinary,other',
            'location_lat' => 'sometimes|numeric|between:-90,90',
            'location_long' => 'sometimes|numeric|between:-180,180',
            'bio' => 'sometimes|nullable|string',
            'interest_ids' => 'sometimes|array',
            'interest_ids.*' => 'integer|exists:interests,id',
        ];
    }
}
