<?php

namespace App\Networks\Google\Api\Requests;

class GoogleAccountPhoneAddedRequest extends GoogleAccountRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            'validated_phone_number' => [
                'required',
                'string',
            ],
        ]);
    }
}
