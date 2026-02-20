<?php

namespace App\Networks\Telegram\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TelegramAndroidCreateAccountsRequest extends FormRequest
{
    public function rules()
    {
        return [
            'accounts' => ['required', 'array'],
            'accounts.*' => ['array'],
        ];
    }
}
