@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.addMark.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.add-marks.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.id') }}
                        </th>
                        <td>
                            {{ $addMark->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.select_enrollment_number') }}
                        </th>
                        <td>
                            {{ $addMark->select_enrollment_number->enrollment_number ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.select_course') }}
                        </th>
                        <td>
                            {{ $addMark->select_course->course_name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.english_typing_speed') }}
                        </th>
                        <td>
                            {{ $addMark->english_typing_speed }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.hindi_typing_speed') }}
                        </th>
                        <td>
                            {{ $addMark->hindi_typing_speed }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.typing_accuracy') }}
                        </th>
                        <td>
                            {{ $addMark->typing_accuracy }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.english_short_hand_speed') }}
                        </th>
                        <td>
                            {{ $addMark->english_short_hand_speed }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.hindi_short_hand_speed') }}
                        </th>
                        <td>
                            {{ $addMark->hindi_short_hand_speed }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.shorthand_accuracy') }}
                        </th>
                        <td>
                            {{ $addMark->shorthand_accuracy }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.session_from') }}
                        </th>
                        <td>
                            {{ $addMark->session_from }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.session_to') }}
                        </th>
                        <td>
                            {{ $addMark->session_to }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.exam_date') }}
                        </th>
                        <td>
                            {{ $addMark->exam_date }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.addMark.fields.issue_date') }}
                        </th>
                        <td>
                            {{ $addMark->issue_date }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.add-marks.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection