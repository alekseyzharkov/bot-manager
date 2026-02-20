<?php

namespace App\Networks\Kick\Api\Requests;

class KickAccountEnableOtpRequest extends KickAccountRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            'secret' => [
                'required',
            ],
        ]);
    }
}
