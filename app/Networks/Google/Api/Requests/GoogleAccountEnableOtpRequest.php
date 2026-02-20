<?php

namespace App\Networks\Google\Api\Requests;

class GoogleAccountEnableOtpRequest extends GoogleAccountRequest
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
