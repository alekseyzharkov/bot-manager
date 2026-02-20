<?php

namespace App\Http\Requests;

class WorkerJobBackToNewStatusRequest extends WorkerJobRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return array_merge(parent::rules(), [
            'job_id' => [
                'required',
            ],
            'error_message' => [
                'nullable',
                'string',
            ],
            'job_execution_time_seconds' => [
                'nullable',
                'integer',
            ],
        ]);
    }
}
