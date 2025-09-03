<?php

namespace App\Http\Requests;

use App\Models\AddStudent;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreAddStudentRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('add_student_create');
    }

    public function rules()
    {
        return [
            'select_course_id' => [
                'required',
                'integer',
            ],
            'full_name' => [
                'string',
                'required',
            ],
            'father_name' => [
                'string',
                'required',
            ],
            'husband_name' => [
                'string',
                'nullable',
            ],
            'mother_name' => [
                'string',
                'required',
            ],
            'gender' => [
                'required',
            ],
            'dob' => [
                'required',
                'date_format:' . config('panel.date_format'),
            ],
            'contact_number' => [
                'string',
                'min:10',
                'max:10',
                'required',
            ],
            'email' => [
                'required',
            ],
            'caste' => [
                'required',
            ],
            'religion' => [
                'string',
                'nullable',
            ],
            'state' => [
                'string',
                'required',
            ],
            'district' => [
                'string',
                'nullable',
            ],
            'pincode' => [
                'string',
                'min:6',
                'max:6',
                'required',
            ],
            'eight' => [
                'string',
                'nullable',
            ],
            'year_of_passing' => [
                'date_format:' . config('panel.date_format'),
                'nullable',
            ],
            'board' => [
                'string',
                'nullable',
            ],
            'roll_no' => [
                'string',
                'nullable',
            ],
            'subject' => [
                'string',
                'nullable',
            ],
            'mark' => [
                'string',
                'nullable',
            ],
            'ten' => [
                'string',
                'nullable',
            ],
            'ten_year_of_passing' => [
                'string',
                'nullable',
            ],
            'ten_board' => [
                'string',
                'nullable',
            ],
            'ten_roll_number' => [
                'string',
                'nullable',
            ],
            'ten_roll_no' => [
                'string',
                'nullable',
            ],
            'ten_subject' => [
                'string',
                'nullable',
            ],
            'ten_mark' => [
                'string',
                'nullable',
            ],
            'twelth' => [
                'string',
                'nullable',
            ],
            'twelve_year_of_passing' => [
                'string',
                'nullable',
            ],
            'twelve_board' => [
                'string',
                'nullable',
            ],
            'twelve_roll_no' => [
                'string',
                'nullable',
            ],
            'twelve_subject' => [
                'string',
                'nullable',
            ],
            'twelve_mark' => [
                'string',
                'nullable',
            ],
            'graduate_diploma' => [
                'string',
                'nullable',
            ],
            'graduate_passing_of_year' => [
                'string',
                'nullable',
            ],
            'graduate_board' => [
                'string',
                'nullable',
            ],
            'graduate_roll_no' => [
                'string',
                'nullable',
            ],
            'graduate_subject' => [
                'string',
                'nullable',
            ],
            'graduate_mark' => [
                'string',
                'nullable',
            ],
        ];
    }
}
