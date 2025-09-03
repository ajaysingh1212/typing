<?php

namespace App\Http\Requests;

use App\Models\AddCourse;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreAddCourseRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('add_course_create');
    }

    public function rules()
    {
        return [
            'course_name' => [
                'string',
                'required',
            ],
        ];
    }
}
