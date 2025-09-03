@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.addStudent.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.add-students.update", [$addStudent->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label class="required" for="select_course_id">{{ trans('cruds.addStudent.fields.select_course') }}</label>
                <select class="form-control select2 {{ $errors->has('select_course') ? 'is-invalid' : '' }}" name="select_course_id" id="select_course_id" required>
                    @foreach($select_courses as $id => $entry)
                        <option value="{{ $id }}" {{ (old('select_course_id') ? old('select_course_id') : $addStudent->select_course->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('select_course'))
                    <span class="text-danger">{{ $errors->first('select_course') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.select_course_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="full_name">{{ trans('cruds.addStudent.fields.full_name') }}</label>
                <input class="form-control {{ $errors->has('full_name') ? 'is-invalid' : '' }}" type="text" name="full_name" id="full_name" value="{{ old('full_name', $addStudent->full_name) }}" required>
                @if($errors->has('full_name'))
                    <span class="text-danger">{{ $errors->first('full_name') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.full_name_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="father_name">{{ trans('cruds.addStudent.fields.father_name') }}</label>
                <input class="form-control {{ $errors->has('father_name') ? 'is-invalid' : '' }}" type="text" name="father_name" id="father_name" value="{{ old('father_name', $addStudent->father_name) }}" required>
                @if($errors->has('father_name'))
                    <span class="text-danger">{{ $errors->first('father_name') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.father_name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="husband_name">{{ trans('cruds.addStudent.fields.husband_name') }}</label>
                <input class="form-control {{ $errors->has('husband_name') ? 'is-invalid' : '' }}" type="text" name="husband_name" id="husband_name" value="{{ old('husband_name', $addStudent->husband_name) }}">
                @if($errors->has('husband_name'))
                    <span class="text-danger">{{ $errors->first('husband_name') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.husband_name_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="mother_name">{{ trans('cruds.addStudent.fields.mother_name') }}</label>
                <input class="form-control {{ $errors->has('mother_name') ? 'is-invalid' : '' }}" type="text" name="mother_name" id="mother_name" value="{{ old('mother_name', $addStudent->mother_name) }}" required>
                @if($errors->has('mother_name'))
                    <span class="text-danger">{{ $errors->first('mother_name') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.mother_name_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required">{{ trans('cruds.addStudent.fields.gender') }}</label>
                <select class="form-control {{ $errors->has('gender') ? 'is-invalid' : '' }}" name="gender" id="gender" required>
                    <option value disabled {{ old('gender', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\AddStudent::GENDER_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('gender', $addStudent->gender) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('gender'))
                    <span class="text-danger">{{ $errors->first('gender') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.gender_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="dob">{{ trans('cruds.addStudent.fields.dob') }}</label>
                <input class="form-control date {{ $errors->has('dob') ? 'is-invalid' : '' }}" type="text" name="dob" id="dob" value="{{ old('dob', $addStudent->dob) }}" required>
                @if($errors->has('dob'))
                    <span class="text-danger">{{ $errors->first('dob') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.dob_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="contact_number">{{ trans('cruds.addStudent.fields.contact_number') }}</label>
                <input class="form-control {{ $errors->has('contact_number') ? 'is-invalid' : '' }}" type="text" name="contact_number" id="contact_number" value="{{ old('contact_number', $addStudent->contact_number) }}" required>
                @if($errors->has('contact_number'))
                    <span class="text-danger">{{ $errors->first('contact_number') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.contact_number_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="email">{{ trans('cruds.addStudent.fields.email') }}</label>
                <input class="form-control {{ $errors->has('email') ? 'is-invalid' : '' }}" type="email" name="email" id="email" value="{{ old('email', $addStudent->email) }}" required>
                @if($errors->has('email'))
                    <span class="text-danger">{{ $errors->first('email') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.email_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required">{{ trans('cruds.addStudent.fields.caste') }}</label>
                <select class="form-control {{ $errors->has('caste') ? 'is-invalid' : '' }}" name="caste" id="caste" required>
                    <option value disabled {{ old('caste', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\AddStudent::CASTE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('caste', $addStudent->caste) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('caste'))
                    <span class="text-danger">{{ $errors->first('caste') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.caste_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="religion">{{ trans('cruds.addStudent.fields.religion') }}</label>
                <input class="form-control {{ $errors->has('religion') ? 'is-invalid' : '' }}" type="text" name="religion" id="religion" value="{{ old('religion', $addStudent->religion) }}">
                @if($errors->has('religion'))
                    <span class="text-danger">{{ $errors->first('religion') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.religion_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="state">{{ trans('cruds.addStudent.fields.state') }}</label>
                <input class="form-control {{ $errors->has('state') ? 'is-invalid' : '' }}" type="text" name="state" id="state" value="{{ old('state', $addStudent->state) }}" required>
                @if($errors->has('state'))
                    <span class="text-danger">{{ $errors->first('state') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.state_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="district">{{ trans('cruds.addStudent.fields.district') }}</label>
                <input class="form-control {{ $errors->has('district') ? 'is-invalid' : '' }}" type="text" name="district" id="district" value="{{ old('district', $addStudent->district) }}">
                @if($errors->has('district'))
                    <span class="text-danger">{{ $errors->first('district') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.district_helper') }}</span>
            </div>
            <div class="form-group">
                <label class="required" for="pincode">{{ trans('cruds.addStudent.fields.pincode') }}</label>
                <input class="form-control {{ $errors->has('pincode') ? 'is-invalid' : '' }}" type="text" name="pincode" id="pincode" value="{{ old('pincode', $addStudent->pincode) }}" required>
                @if($errors->has('pincode'))
                    <span class="text-danger">{{ $errors->first('pincode') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.pincode_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="full_address">{{ trans('cruds.addStudent.fields.full_address') }}</label>
                <textarea class="form-control ckeditor {{ $errors->has('full_address') ? 'is-invalid' : '' }}" name="full_address" id="full_address">{!! old('full_address', $addStudent->full_address) !!}</textarea>
                @if($errors->has('full_address'))
                    <span class="text-danger">{{ $errors->first('full_address') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.full_address_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="eight">{{ trans('cruds.addStudent.fields.eight') }}</label>
                <input class="form-control {{ $errors->has('eight') ? 'is-invalid' : '' }}" type="text" name="eight" id="eight" value="{{ old('eight', $addStudent->eight) }}">
                @if($errors->has('eight'))
                    <span class="text-danger">{{ $errors->first('eight') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.eight_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="year_of_passing">{{ trans('cruds.addStudent.fields.year_of_passing') }}</label>
                <input class="form-control date {{ $errors->has('year_of_passing') ? 'is-invalid' : '' }}" type="text" name="year_of_passing" id="year_of_passing" value="{{ old('year_of_passing', $addStudent->year_of_passing) }}">
                @if($errors->has('year_of_passing'))
                    <span class="text-danger">{{ $errors->first('year_of_passing') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.year_of_passing_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="board">{{ trans('cruds.addStudent.fields.board') }}</label>
                <input class="form-control {{ $errors->has('board') ? 'is-invalid' : '' }}" type="text" name="board" id="board" value="{{ old('board', $addStudent->board) }}">
                @if($errors->has('board'))
                    <span class="text-danger">{{ $errors->first('board') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.board_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="roll_no">{{ trans('cruds.addStudent.fields.roll_no') }}</label>
                <input class="form-control {{ $errors->has('roll_no') ? 'is-invalid' : '' }}" type="text" name="roll_no" id="roll_no" value="{{ old('roll_no', $addStudent->roll_no) }}">
                @if($errors->has('roll_no'))
                    <span class="text-danger">{{ $errors->first('roll_no') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.roll_no_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="subject">{{ trans('cruds.addStudent.fields.subject') }}</label>
                <input class="form-control {{ $errors->has('subject') ? 'is-invalid' : '' }}" type="text" name="subject" id="subject" value="{{ old('subject', $addStudent->subject) }}">
                @if($errors->has('subject'))
                    <span class="text-danger">{{ $errors->first('subject') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.subject_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="mark">{{ trans('cruds.addStudent.fields.mark') }}</label>
                <input class="form-control {{ $errors->has('mark') ? 'is-invalid' : '' }}" type="text" name="mark" id="mark" value="{{ old('mark', $addStudent->mark) }}">
                @if($errors->has('mark'))
                    <span class="text-danger">{{ $errors->first('mark') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.mark_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="ten">{{ trans('cruds.addStudent.fields.ten') }}</label>
                <input class="form-control {{ $errors->has('ten') ? 'is-invalid' : '' }}" type="text" name="ten" id="ten" value="{{ old('ten', $addStudent->ten) }}">
                @if($errors->has('ten'))
                    <span class="text-danger">{{ $errors->first('ten') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.ten_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="ten_year_of_passing">{{ trans('cruds.addStudent.fields.ten_year_of_passing') }}</label>
                <input class="form-control {{ $errors->has('ten_year_of_passing') ? 'is-invalid' : '' }}" type="text" name="ten_year_of_passing" id="ten_year_of_passing" value="{{ old('ten_year_of_passing', $addStudent->ten_year_of_passing) }}">
                @if($errors->has('ten_year_of_passing'))
                    <span class="text-danger">{{ $errors->first('ten_year_of_passing') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.ten_year_of_passing_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="ten_board">{{ trans('cruds.addStudent.fields.ten_board') }}</label>
                <input class="form-control {{ $errors->has('ten_board') ? 'is-invalid' : '' }}" type="text" name="ten_board" id="ten_board" value="{{ old('ten_board', $addStudent->ten_board) }}">
                @if($errors->has('ten_board'))
                    <span class="text-danger">{{ $errors->first('ten_board') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.ten_board_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="ten_roll_number">{{ trans('cruds.addStudent.fields.ten_roll_number') }}</label>
                <input class="form-control {{ $errors->has('ten_roll_number') ? 'is-invalid' : '' }}" type="text" name="ten_roll_number" id="ten_roll_number" value="{{ old('ten_roll_number', $addStudent->ten_roll_number) }}">
                @if($errors->has('ten_roll_number'))
                    <span class="text-danger">{{ $errors->first('ten_roll_number') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.ten_roll_number_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="ten_roll_no">{{ trans('cruds.addStudent.fields.ten_roll_no') }}</label>
                <input class="form-control {{ $errors->has('ten_roll_no') ? 'is-invalid' : '' }}" type="text" name="ten_roll_no" id="ten_roll_no" value="{{ old('ten_roll_no', $addStudent->ten_roll_no) }}">
                @if($errors->has('ten_roll_no'))
                    <span class="text-danger">{{ $errors->first('ten_roll_no') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.ten_roll_no_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="ten_subject">{{ trans('cruds.addStudent.fields.ten_subject') }}</label>
                <input class="form-control {{ $errors->has('ten_subject') ? 'is-invalid' : '' }}" type="text" name="ten_subject" id="ten_subject" value="{{ old('ten_subject', $addStudent->ten_subject) }}">
                @if($errors->has('ten_subject'))
                    <span class="text-danger">{{ $errors->first('ten_subject') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.ten_subject_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="ten_mark">{{ trans('cruds.addStudent.fields.ten_mark') }}</label>
                <input class="form-control {{ $errors->has('ten_mark') ? 'is-invalid' : '' }}" type="text" name="ten_mark" id="ten_mark" value="{{ old('ten_mark', $addStudent->ten_mark) }}">
                @if($errors->has('ten_mark'))
                    <span class="text-danger">{{ $errors->first('ten_mark') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.ten_mark_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="twelth">{{ trans('cruds.addStudent.fields.twelth') }}</label>
                <input class="form-control {{ $errors->has('twelth') ? 'is-invalid' : '' }}" type="text" name="twelth" id="twelth" value="{{ old('twelth', $addStudent->twelth) }}">
                @if($errors->has('twelth'))
                    <span class="text-danger">{{ $errors->first('twelth') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.twelth_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="twelve_year_of_passing">{{ trans('cruds.addStudent.fields.twelve_year_of_passing') }}</label>
                <input class="form-control {{ $errors->has('twelve_year_of_passing') ? 'is-invalid' : '' }}" type="text" name="twelve_year_of_passing" id="twelve_year_of_passing" value="{{ old('twelve_year_of_passing', $addStudent->twelve_year_of_passing) }}">
                @if($errors->has('twelve_year_of_passing'))
                    <span class="text-danger">{{ $errors->first('twelve_year_of_passing') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.twelve_year_of_passing_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="twelve_board">{{ trans('cruds.addStudent.fields.twelve_board') }}</label>
                <input class="form-control {{ $errors->has('twelve_board') ? 'is-invalid' : '' }}" type="text" name="twelve_board" id="twelve_board" value="{{ old('twelve_board', $addStudent->twelve_board) }}">
                @if($errors->has('twelve_board'))
                    <span class="text-danger">{{ $errors->first('twelve_board') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.twelve_board_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="twelve_roll_no">{{ trans('cruds.addStudent.fields.twelve_roll_no') }}</label>
                <input class="form-control {{ $errors->has('twelve_roll_no') ? 'is-invalid' : '' }}" type="text" name="twelve_roll_no" id="twelve_roll_no" value="{{ old('twelve_roll_no', $addStudent->twelve_roll_no) }}">
                @if($errors->has('twelve_roll_no'))
                    <span class="text-danger">{{ $errors->first('twelve_roll_no') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.twelve_roll_no_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="twelve_subject">{{ trans('cruds.addStudent.fields.twelve_subject') }}</label>
                <input class="form-control {{ $errors->has('twelve_subject') ? 'is-invalid' : '' }}" type="text" name="twelve_subject" id="twelve_subject" value="{{ old('twelve_subject', $addStudent->twelve_subject) }}">
                @if($errors->has('twelve_subject'))
                    <span class="text-danger">{{ $errors->first('twelve_subject') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.twelve_subject_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="twelve_mark">{{ trans('cruds.addStudent.fields.twelve_mark') }}</label>
                <input class="form-control {{ $errors->has('twelve_mark') ? 'is-invalid' : '' }}" type="text" name="twelve_mark" id="twelve_mark" value="{{ old('twelve_mark', $addStudent->twelve_mark) }}">
                @if($errors->has('twelve_mark'))
                    <span class="text-danger">{{ $errors->first('twelve_mark') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.twelve_mark_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="graduate_diploma">{{ trans('cruds.addStudent.fields.graduate_diploma') }}</label>
                <input class="form-control {{ $errors->has('graduate_diploma') ? 'is-invalid' : '' }}" type="text" name="graduate_diploma" id="graduate_diploma" value="{{ old('graduate_diploma', $addStudent->graduate_diploma) }}">
                @if($errors->has('graduate_diploma'))
                    <span class="text-danger">{{ $errors->first('graduate_diploma') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.graduate_diploma_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="graduate_passing_of_year">{{ trans('cruds.addStudent.fields.graduate_passing_of_year') }}</label>
                <input class="form-control {{ $errors->has('graduate_passing_of_year') ? 'is-invalid' : '' }}" type="text" name="graduate_passing_of_year" id="graduate_passing_of_year" value="{{ old('graduate_passing_of_year', $addStudent->graduate_passing_of_year) }}">
                @if($errors->has('graduate_passing_of_year'))
                    <span class="text-danger">{{ $errors->first('graduate_passing_of_year') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.graduate_passing_of_year_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="graduate_board">{{ trans('cruds.addStudent.fields.graduate_board') }}</label>
                <input class="form-control {{ $errors->has('graduate_board') ? 'is-invalid' : '' }}" type="text" name="graduate_board" id="graduate_board" value="{{ old('graduate_board', $addStudent->graduate_board) }}">
                @if($errors->has('graduate_board'))
                    <span class="text-danger">{{ $errors->first('graduate_board') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.graduate_board_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="graduate_roll_no">{{ trans('cruds.addStudent.fields.graduate_roll_no') }}</label>
                <input class="form-control {{ $errors->has('graduate_roll_no') ? 'is-invalid' : '' }}" type="text" name="graduate_roll_no" id="graduate_roll_no" value="{{ old('graduate_roll_no', $addStudent->graduate_roll_no) }}">
                @if($errors->has('graduate_roll_no'))
                    <span class="text-danger">{{ $errors->first('graduate_roll_no') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.graduate_roll_no_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="graduate_subject">{{ trans('cruds.addStudent.fields.graduate_subject') }}</label>
                <input class="form-control {{ $errors->has('graduate_subject') ? 'is-invalid' : '' }}" type="text" name="graduate_subject" id="graduate_subject" value="{{ old('graduate_subject', $addStudent->graduate_subject) }}">
                @if($errors->has('graduate_subject'))
                    <span class="text-danger">{{ $errors->first('graduate_subject') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.graduate_subject_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="graduate_mark">{{ trans('cruds.addStudent.fields.graduate_mark') }}</label>
                <input class="form-control {{ $errors->has('graduate_mark') ? 'is-invalid' : '' }}" type="text" name="graduate_mark" id="graduate_mark" value="{{ old('graduate_mark', $addStudent->graduate_mark) }}">
                @if($errors->has('graduate_mark'))
                    <span class="text-danger">{{ $errors->first('graduate_mark') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.graduate_mark_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="profile_photo">{{ trans('cruds.addStudent.fields.profile_photo') }}</label>
                <div class="needsclick dropzone {{ $errors->has('profile_photo') ? 'is-invalid' : '' }}" id="profile_photo-dropzone">
                </div>
                @if($errors->has('profile_photo'))
                    <span class="text-danger">{{ $errors->first('profile_photo') }}</span>
                @endif
                <span class="help-block">{{ trans('cruds.addStudent.fields.profile_photo_helper') }}</span>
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

@section('scripts')
<script>
    $(document).ready(function () {
  function SimpleUploadAdapter(editor) {
    editor.plugins.get('FileRepository').createUploadAdapter = function(loader) {
      return {
        upload: function() {
          return loader.file
            .then(function (file) {
              return new Promise(function(resolve, reject) {
                // Init request
                var xhr = new XMLHttpRequest();
                xhr.open('POST', '{{ route('admin.add-students.storeCKEditorImages') }}', true);
                xhr.setRequestHeader('x-csrf-token', window._token);
                xhr.setRequestHeader('Accept', 'application/json');
                xhr.responseType = 'json';

                // Init listeners
                var genericErrorText = `Couldn't upload file: ${ file.name }.`;
                xhr.addEventListener('error', function() { reject(genericErrorText) });
                xhr.addEventListener('abort', function() { reject() });
                xhr.addEventListener('load', function() {
                  var response = xhr.response;

                  if (!response || xhr.status !== 201) {
                    return reject(response && response.message ? `${genericErrorText}\n${xhr.status} ${response.message}` : `${genericErrorText}\n ${xhr.status} ${xhr.statusText}`);
                  }

                  $('form').append('<input type="hidden" name="ck-media[]" value="' + response.id + '">');

                  resolve({ default: response.url });
                });

                if (xhr.upload) {
                  xhr.upload.addEventListener('progress', function(e) {
                    if (e.lengthComputable) {
                      loader.uploadTotal = e.total;
                      loader.uploaded = e.loaded;
                    }
                  });
                }

                // Send request
                var data = new FormData();
                data.append('upload', file);
                data.append('crud_id', '{{ $addStudent->id ?? 0 }}');
                xhr.send(data);
              });
            })
        }
      };
    }
  }

  var allEditors = document.querySelectorAll('.ckeditor');
  for (var i = 0; i < allEditors.length; ++i) {
    ClassicEditor.create(
      allEditors[i], {
        extraPlugins: [SimpleUploadAdapter]
      }
    );
  }
});
</script>

<script>
    Dropzone.options.profilePhotoDropzone = {
    url: '{{ route('admin.add-students.storeMedia') }}',
    maxFilesize: 20, // MB
    acceptedFiles: '.jpeg,.jpg,.png,.gif',
    maxFiles: 1,
    addRemoveLinks: true,
    headers: {
      'X-CSRF-TOKEN': "{{ csrf_token() }}"
    },
    params: {
      size: 20,
      width: 4096,
      height: 4096
    },
    success: function (file, response) {
      $('form').find('input[name="profile_photo"]').remove()
      $('form').append('<input type="hidden" name="profile_photo" value="' + response.name + '">')
    },
    removedfile: function (file) {
      file.previewElement.remove()
      if (file.status !== 'error') {
        $('form').find('input[name="profile_photo"]').remove()
        this.options.maxFiles = this.options.maxFiles + 1
      }
    },
    init: function () {
@if(isset($addStudent) && $addStudent->profile_photo)
      var file = {!! json_encode($addStudent->profile_photo) !!}
          this.options.addedfile.call(this, file)
      this.options.thumbnail.call(this, file, file.preview ?? file.preview_url)
      file.previewElement.classList.add('dz-complete')
      $('form').append('<input type="hidden" name="profile_photo" value="' + file.file_name + '">')
      this.options.maxFiles = this.options.maxFiles - 1
@endif
    },
    error: function (file, response) {
        if ($.type(response) === 'string') {
            var message = response //dropzone sends it's own error messages in string
        } else {
            var message = response.errors.file
        }
        file.previewElement.classList.add('dz-error')
        _ref = file.previewElement.querySelectorAll('[data-dz-errormessage]')
        _results = []
        for (_i = 0, _len = _ref.length; _i < _len; _i++) {
            node = _ref[_i]
            _results.push(node.textContent = message)
        }

        return _results
    }
}

</script>
@endsection