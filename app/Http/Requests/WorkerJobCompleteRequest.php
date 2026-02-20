<?php

namespace App\Http\Requests;

use App\Networks\Telegram\Enums\TelegramAccountType;
use Illuminate\Validation\Rule;

class WorkerJobCompleteRequest extends WorkerJobRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            'worker_job_id' => [
                'required',
            ],
            'options' => [
                'nullable',
                'array',
            ],
            'options.order_start_count' => [
                'nullable',
                'int',
            ],
            'options.account_type' => [
                'nullable',
                Rule::in(TelegramAccountType::all()),
            ],
            'options.phone_number' => [
                'nullable',
            ],
            'options.premium_expiration_date' => [
                'nullable',
                'date',
            ],
            'options.job_execution_time_seconds' => [
                'nullable',
                'integer',
            ],
            'options.stream_online' => [
                'nullable',
                'boolean',
            ],
        ]);
    }
}
