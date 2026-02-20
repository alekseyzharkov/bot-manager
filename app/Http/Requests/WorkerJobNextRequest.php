<?php

namespace App\Http\Requests;

use App\Enums\ProxyCategory;
use Illuminate\Validation\Rule;

class WorkerJobNextRequest extends WorkerJobRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            'api_token' => [
                'required',
            ],
            'roles' => [
                'nullable',
                'string',
            ],
            'proxy_category' => [
                'nullable',
                'string',
                Rule::in(ProxyCategory::all()),
            ],
        ]);
    }
}
