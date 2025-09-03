@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.addMark.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.add-marks.update", [$addMark->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="select_enrollment_number_id">{{ trans('cruds.addMark.fields.select_enrollment_number') }}</label>
                <select class="form-control select2 {{ $errors->has('select_enrollment_number') ? 'is-invalid' : '' }}" name="select_enrollment_number_id" id="select_enrollment_number_id" required>
                    @foreach($select_enrollment_numbers as $id => $entry)
                        <option value="{{ $id }}" {{ (old('select_enrollment_number_id') ? old('select_enrollment_number_id') : $addMark->select_enrollment_number->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('select_enrollment_number'))
                    <span class="text-danger">{{ $errors->first('select_enrollment_number') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.select_enrollment_number_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="select_course_id">{{ trans('cruds.addMark.fields.select_course') }}</label>
                <select class="form-control select2 {{ $errors->has('select_course') ? 'is-invalid' : '' }}" name="select_course_id" id="select_course_id">
                    @foreach($select_courses as $id => $entry)
                        <option value="{{ $id }}" {{ (old('select_course_id') ? old('select_course_id') : $addMark->select_course->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('select_course'))
                    <span class="text-danger">{{ $errors->first('select_course') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.select_course_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="english_typing_speed">{{ trans('cruds.addMark.fields.english_typing_speed') }}</label>
                <input class="form-control {{ $errors->has('english_typing_speed') ? 'is-invalid' : '' }}" type="text" name="english_typing_speed" id="english_typing_speed" value="{{ old('english_typing_speed', $addMark->english_typing_speed) }}">
                @if($errors->has('english_typing_speed'))
                    <span class="text-danger">{{ $errors->first('english_typing_speed') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.english_typing_speed_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="hindi_typing_speed">{{ trans('cruds.addMark.fields.hindi_typing_speed') }}</label>
                <input class="form-control {{ $errors->has('hindi_typing_speed') ? 'is-invalid' : '' }}" type="text" name="hindi_typing_speed" id="hindi_typing_speed" value="{{ old('hindi_typing_speed', $addMark->hindi_typing_speed) }}">
                @if($errors->has('hindi_typing_speed'))
                    <span class="text-danger">{{ $errors->first('hindi_typing_speed') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.hindi_typing_speed_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="typing_accuracy">{{ trans('cruds.addMark.fields.typing_accuracy') }}</label>
                <input class="form-control {{ $errors->has('typing_accuracy') ? 'is-invalid' : '' }}" type="text" name="typing_accuracy" id="typing_accuracy" value="{{ old('typing_accuracy', $addMark->typing_accuracy) }}">
                @if($errors->has('typing_accuracy'))
                    <span class="text-danger">{{ $errors->first('typing_accuracy') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.typing_accuracy_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="english_short_hand_speed">{{ trans('cruds.addMark.fields.english_short_hand_speed') }}</label>
                <input class="form-control {{ $errors->has('english_short_hand_speed') ? 'is-invalid' : '' }}" type="text" name="english_short_hand_speed" id="english_short_hand_speed" value="{{ old('english_short_hand_speed', $addMark->english_short_hand_speed) }}">
                @if($errors->has('english_short_hand_speed'))
                    <span class="text-danger">{{ $errors->first('english_short_hand_speed') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.english_short_hand_speed_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="hindi_short_hand_speed">{{ trans('cruds.addMark.fields.hindi_short_hand_speed') }}</label>
                <input class="form-control {{ $errors->has('hindi_short_hand_speed') ? 'is-invalid' : '' }}" type="text" name="hindi_short_hand_speed" id="hindi_short_hand_speed" value="{{ old('hindi_short_hand_speed', $addMark->hindi_short_hand_speed) }}">
                @if($errors->has('hindi_short_hand_speed'))
                    <span class="text-danger">{{ $errors->first('hindi_short_hand_speed') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.hindi_short_hand_speed_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="shorthand_accuracy">{{ trans('cruds.addMark.fields.shorthand_accuracy') }}</label>
                <input class="form-control {{ $errors->has('shorthand_accuracy') ? 'is-invalid' : '' }}" type="text" name="shorthand_accuracy" id="shorthand_accuracy" value="{{ old('shorthand_accuracy', $addMark->shorthand_accuracy) }}">
                @if($errors->has('shorthand_accuracy'))
                    <span class="text-danger">{{ $errors->first('shorthand_accuracy') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.shorthand_accuracy_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="session_from">{{ trans('cruds.addMark.fields.session_from') }}</label>
                <input class="form-control date {{ $errors->has('session_from') ? 'is-invalid' : '' }}" type="text" name="session_from" id="session_from" value="{{ old('session_from', $addMark->session_from) }}">
                @if($errors->has('session_from'))
                    <span class="text-danger">{{ $errors->first('session_from') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.session_from_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="session_to">{{ trans('cruds.addMark.fields.session_to') }}</label>
                <input class="form-control date {{ $errors->has('session_to') ? 'is-invalid' : '' }}" type="text" name="session_to" id="session_to" value="{{ old('session_to', $addMark->session_to) }}">
                @if($errors->has('session_to'))
                    <span class="text-danger">{{ $errors->first('session_to') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.session_to_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="exam_date">{{ trans('cruds.addMark.fields.exam_date') }}</label>
                <input class="form-control date {{ $errors->has('exam_date') ? 'is-invalid' : '' }}" type="text" name="exam_date" id="exam_date" value="{{ old('exam_date', $addMark->exam_date) }}">
                @if($errors->has('exam_date'))
                    <span class="text-danger">{{ $errors->first('exam_date') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.exam_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="issue_date">{{ trans('cruds.addMark.fields.issue_date') }}</label>
                <input class="form-control date {{ $errors->has('issue_date') ? 'is-invalid' : '' }}" type="text" name="issue_date" id="issue_date" value="{{ old('issue_date', $addMark->issue_date) }}">
                @if($errors->has('issue_date'))
                    <span class="text-danger">{{ $errors->first('issue_date') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addMark.fields.issue_date_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection