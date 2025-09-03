<?php

namespace App\Http\Requests;

use App\Models\AddMark;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreAddMarkRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('add_mark_create');
    }

    public function rules()
    {
        return [
            'select_enrollment_number_id' => [
                'required',
                'integer',
            ],
            'english_typing_speed' => [
                'string',
                'nullable',
            ],
            'hindi_typing_speed' => [
                'string',
                'nullable',
            ],
            'typing_accuracy' => [
                'string',
                'nullable',
            ],
            'english_short_hand_speed' => [
                'string',
                'nullable',
            ],
            'hindi_short_hand_speed' => [
                'string',
                'nullable',
            ],
            'shorthand_accuracy' => [
                'string',
                'nullable',
            ],
            'session_from' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'session_to' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'exam_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'issue_date' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
        ];
    }
}
