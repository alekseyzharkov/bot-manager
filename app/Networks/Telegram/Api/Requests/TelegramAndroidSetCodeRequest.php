<?php

namespace App\Networks\Telegram\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TelegramAndroidSetCodeRequest extends FormRequest
{
    public function rules()
    {
        return [
            'account_id' => ['required', 'int', 'exists:telegram_accounts,id'],
            'code' => ['required', 'string'],
        ];
    }
}
