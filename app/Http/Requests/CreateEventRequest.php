<?php

namespace App\Http\Requests;

use App\Support\RoleName;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class CreateEventRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->role->name === RoleName::ORGANIZER;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "title" => "required|string|max:255",
            "description" => "required|string",
            "start_date" => "required|date",
            "end_date" => "required|date",
            "location" => "required|string|max:255",
            "capacity" => "required|integer|min:1",
        ];
    }
}
