<?php

namespace App\Http\Requests;

use App\Models\AddCourse;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class UpdateAddCourseRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('add_course_edit');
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
