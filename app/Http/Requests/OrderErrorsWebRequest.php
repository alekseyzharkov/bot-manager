<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderErrorsWebRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'order_id' => ['required','integer', 'exists:orders,id'],
            'only_errors' => ['nullable', 'bool'],
        ];
    }
}
