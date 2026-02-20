<?php

namespace App\Networks\Telegram\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddTelegramAccountRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'add_account' => ['nullable', 'bool'],
            'phone_number' => ['required_with:add_account', 'string'],
            'password' => ['required_with:add_account', 'string'],
            'add_code' => ['nullable', 'bool'],
            'action_id' => ['required_with:add_code'],
            'authentication_code' => ['required_with:add_code', 'string'],
            'custom_id' => ['nullable', 'string'],
            'purpose' => ['nullable', 'string'],
        ];
    }
}
