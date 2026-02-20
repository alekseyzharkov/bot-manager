<?php

namespace App\Networks\Youtube\Api\Requests;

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
            'google_account_id' => ['required', 'int', 'exists:google_accounts,id'],
            'youtube_channel_id' => ['required', 'int', 'exists:youtube_channels,id'],
        ];
    }
}
