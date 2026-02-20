<?php

namespace App\Networks\Twitter\Api\Requests;

class TwitterAccountEnableOtpRequest extends TwitterAccountRequest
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
