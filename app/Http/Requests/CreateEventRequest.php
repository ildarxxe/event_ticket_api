<?php

namespace App\Http\Requests;

use App\Exceptions\AppException;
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
//        if ($this->user()->role === RoleName::ORGANIZER) {
//            return true;
//        }
//        throw new AppException(
//            message: "You don't have permission to create events.",
//            errorCode: "FORBIDDEN",
//            status: 403,
//        ); TODO return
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
            "title" => "required|string|max:255",
            "description" => "required|string",
            "start_date" => "required|date",
            "end_date" => "required|date",
            "location" => "required|string|max:255",
            "capacity" => "required|integer|min:1",
        ];
    }
}
