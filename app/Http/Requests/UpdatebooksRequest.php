<?php

namespace App\Http\Requests;

use App\Models\books;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatebooksRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:100'],
            'author' => ['required', 'string', 'max:50'],
            'category' => ['required', 'in:'.implode(',', books::CATEGORIES)],
            'unit_price' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'description' => ['required', 'string'],
            'availability_status' => ['required', 'in:'.implode(',', books::AVAILABILITY_STATUSES)],
        ];
    }
}
