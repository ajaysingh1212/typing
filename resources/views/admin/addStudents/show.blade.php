@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.addStudent.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.add-students.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.id') }}
                        </th>
                        <td>
                            {{ $addStudent->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.select_course') }}
                        </th>
                        <td>
                            {{ $addStudent->select_course->course_name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.full_name') }}
                        </th>
                        <td>
                            {{ $addStudent->full_name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.father_name') }}
                        </th>
                        <td>
                            {{ $addStudent->father_name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.husband_name') }}
                        </th>
                        <td>
                            {{ $addStudent->husband_name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.mother_name') }}
                        </th>
                        <td>
                            {{ $addStudent->mother_name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.gender') }}
                        </th>
                        <td>
                            {{ App\Models\AddStudent::GENDER_SELECT[$addStudent->gender] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.dob') }}
                        </th>
                        <td>
                            {{ $addStudent->dob }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.contact_number') }}
                        </th>
                        <td>
                            {{ $addStudent->contact_number }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.email') }}
                        </th>
                        <td>
                            {{ $addStudent->email }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.caste') }}
                        </th>
                        <td>
                            {{ App\Models\AddStudent::CASTE_SELECT[$addStudent->caste] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.religion') }}
                        </th>
                        <td>
                            {{ $addStudent->religion }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.state') }}
                        </th>
                        <td>
                            {{ $addStudent->state }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.district') }}
                        </th>
                        <td>
                            {{ $addStudent->district }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.pincode') }}
                        </th>
                        <td>
                            {{ $addStudent->pincode }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.full_address') }}
                        </th>
                        <td>
                            {!! $addStudent->full_address !!}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.eight') }}
                        </th>
                        <td>
                            {{ $addStudent->eight }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.year_of_passing') }}
                        </th>
                        <td>
                            {{ $addStudent->year_of_passing }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.board') }}
                        </th>
                        <td>
                            {{ $addStudent->board }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.roll_no') }}
                        </th>
                        <td>
                            {{ $addStudent->roll_no }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.subject') }}
                        </th>
                        <td>
                            {{ $addStudent->subject }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.mark') }}
                        </th>
                        <td>
                            {{ $addStudent->mark }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten') }}
                        </th>
                        <td>
                            {{ $addStudent->ten }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_year_of_passing') }}
                        </th>
                        <td>
                            {{ $addStudent->ten_year_of_passing }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_board') }}
                        </th>
                        <td>
                            {{ $addStudent->ten_board }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_roll_number') }}
                        </th>
                        <td>
                            {{ $addStudent->ten_roll_number }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_roll_no') }}
                        </th>
                        <td>
                            {{ $addStudent->ten_roll_no }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_subject') }}
                        </th>
                        <td>
                            {{ $addStudent->ten_subject }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_mark') }}
                        </th>
                        <td>
                            {{ $addStudent->ten_mark }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelth') }}
                        </th>
                        <td>
                            {{ $addStudent->twelth }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_year_of_passing') }}
                        </th>
                        <td>
                            {{ $addStudent->twelve_year_of_passing }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_board') }}
                        </th>
                        <td>
                            {{ $addStudent->twelve_board }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_roll_no') }}
                        </th>
                        <td>
                            {{ $addStudent->twelve_roll_no }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_subject') }}
                        </th>
                        <td>
                            {{ $addStudent->twelve_subject }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_mark') }}
                        </th>
                        <td>
                            {{ $addStudent->twelve_mark }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_diploma') }}
                        </th>
                        <td>
                            {{ $addStudent->graduate_diploma }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_passing_of_year') }}
                        </th>
                        <td>
                            {{ $addStudent->graduate_passing_of_year }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_board') }}
                        </th>
                        <td>
                            {{ $addStudent->graduate_board }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_roll_no') }}
                        </th>
                        <td>
                            {{ $addStudent->graduate_roll_no }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_subject') }}
                        </th>
                        <td>
                            {{ $addStudent->graduate_subject }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_mark') }}
                        </th>
                        <td>
                            {{ $addStudent->graduate_mark }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.profile_photo') }}
                        </th>
                        <td>
                            @if($addStudent->profile_photo)
                                <a href="{{ $addStudent->profile_photo->getUrl() }}" target="_blank" style="display: inline-block">
                                    <img src="{{ $addStudent->profile_photo->getUrl('thumb') }}">
                                </a>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addStudent.fields.enrollment_number') }}
                        </th>
                        <td>
                            {{ $addStudent->enrollment_number }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.add-students.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        {{ trans('global.relatedData') }}
    </div>
    <ul class="nav nav-tabs" role="tablist" id="relationship-tabs">
        <li class="nav-item">
            <a class="nav-link" href="#select_enrollment_number_add_marks" role="tab" data-toggle="tab">
                {{ trans('cruds.addMark.title') }}
            </a>
        </li>
    </ul>
    <div class="tab-content">
        <div class="tab-pane" role="tabpanel" id="select_enrollment_number_add_marks">
            @includeIf('admin.addStudents.relationships.selectEnrollmentNumberAddMarks', ['addMarks' => $addStudent->selectEnrollmentNumberAddMarks])
        </div>
    </div>
</div>

@endsection