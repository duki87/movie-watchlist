<?php

namespace App\Http\Requests;

use App\Enums\WatchStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateWatchlistRequest extends FormRequest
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
            'status' => ['sometimes', Rule::enum(WatchStatus::class)],
            'personal_rating' => ['sometimes', 'nullable', 'numeric', 'min:1', 'max:10'],
            'note' => ['sometimes', 'nullable', 'string'],
            'is_favorite' => ['sometimes', 'boolean'],
        ];
    }
}
