<?php

namespace App\Http\Requests;

use App\Models\AddStudent;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyAddStudentRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('add_student_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:add_students,id',
        ];
    }
}
