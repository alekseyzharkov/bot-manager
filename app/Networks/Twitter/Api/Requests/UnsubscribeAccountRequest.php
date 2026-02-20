<?php

namespace App\Networks\Twitter\Api\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UnsubscribeAccountRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'twitter_account_id' => ['required', 'int', 'exists:twitter_accounts,id'],
            'twitter_channel_id' => ['required', 'int', 'exists:twitter_channels,id'],
        ];
    }
}
