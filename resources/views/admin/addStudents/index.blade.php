@extends('layouts.admin')
@section('content')
@can('add_student_create')
    <div style="margin-bottom: 10px;" class="row">
        <div class="col-lg-12">
            <a class="btn btn-success" href="{{ route('admin.add-students.create') }}">
                {{ trans('global.add') }} {{ trans('cruds.addStudent.title_singular') }}
            </a>
        </div>
    </div>
@endcan
<div class="card">
    <div class="card-header">
        {{ trans('cruds.addStudent.title_singular') }} {{ trans('global.list') }}
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class=" table table-bordered table-striped table-hover datatable datatable-AddStudent">
                <thead>
                    <tr>
                        <th width="10">

                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.id') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.select_course') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.full_name') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.father_name') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.husband_name') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.mother_name') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.gender') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.dob') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.contact_number') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.email') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.caste') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.religion') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.state') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.district') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.pincode') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.eight') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.year_of_passing') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.board') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.roll_no') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.subject') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.mark') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_year_of_passing') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_board') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_roll_number') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_roll_no') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_subject') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.ten_mark') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelth') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_year_of_passing') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_board') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_roll_no') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_subject') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.twelve_mark') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_diploma') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_passing_of_year') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_board') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_roll_no') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_subject') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.graduate_mark') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.profile_photo') }}
                        </th>
                        <th>
                            {{ trans('cruds.addStudent.fields.enrollment_number') }}
                        </th>
                        <th>
                            &nbsp;
                        </th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($addStudents as $key => $addStudent)
                        <tr data-entry-id="{{ $addStudent->id }}">
                            <td>

                            </td>
                            <td>
                                {{ $addStudent->id ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->select_course->course_name ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->full_name ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->father_name ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->husband_name ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->mother_name ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\AddStudent::GENDER_SELECT[$addStudent->gender] ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->dob ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->contact_number ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->email ?? '' }}
                            </td>
                            <td>
                                {{ App\Models\AddStudent::CASTE_SELECT[$addStudent->caste] ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->religion ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->state ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->district ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->pincode ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->eight ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->year_of_passing ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->board ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->roll_no ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->subject ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->mark ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->ten ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->ten_year_of_passing ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->ten_board ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->ten_roll_number ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->ten_roll_no ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->ten_subject ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->ten_mark ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->twelth ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->twelve_year_of_passing ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->twelve_board ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->twelve_roll_no ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->twelve_subject ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->twelve_mark ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->graduate_diploma ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->graduate_passing_of_year ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->graduate_board ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->graduate_roll_no ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->graduate_subject ?? '' }}
                            </td>
                            <td>
                                {{ $addStudent->graduate_mark ?? '' }}
                            </td>
                            <td>
                                @if($addStudent->profile_photo)
                                    <a href="{{ $addStudent->profile_photo->getUrl() }}" target="_blank" style="display: inline-block">
                                        <img src="{{ $addStudent->profile_photo->getUrl('thumb') }}">
                                    </a>
                                @endif
                            </td>
                            <td>
                                {{ $addStudent->enrollment_number ?? '' }}
                            </td>
                            <td>
                                @can('add_student_show')
                                    <a class="btn btn-xs btn-primary" href="{{ route('admin.add-students.show', $addStudent->id) }}">
                                        {{ trans('global.view') }}
                                    </a>
                                @endcan

                                @can('add_student_edit')
                                    <a class="btn btn-xs btn-info" href="{{ route('admin.add-students.edit', $addStudent->id) }}">
                                        {{ trans('global.edit') }}
                                    </a>
                                @endcan

                                @can('add_student_delete')
                                    <form action="{{ route('admin.add-students.destroy', $addStudent->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
                                        <input type="hidden" name="_method" value="DELETE">
                                        <input type="hidden" name="_token" value="{{ csrf_token() }}">
                                        <input type="submit" class="btn btn-xs btn-danger" value="{{ trans('global.delete') }}">
                                    </form>
                                @endcan

                            </td>

                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>



@endsection
@section('scripts')
@parent
<script>
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('add_student_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.add-students.massDestroy') }}",
    className: 'btn-danger',
    action: function (e, dt, node, config) {
      var ids = $.map(dt.rows({ selected: true }).nodes(), function (entry) {
          return $(entry).data('entry-id')
      });

      if (ids.length === 0) {
        alert('{{ trans('global.datatables.zero_selected') }}')

        return
      }

      if (confirm('{{ trans('global.areYouSure') }}')) {
        $.ajax({
          headers: {'x-csrf-token': _token},
          method: 'POST',
          url: config.url,
          data: { ids: ids, _method: 'DELETE' }})
          .done(function () { location.reload() })
      }
    }
  }
  dtButtons.push(deleteButton)
@endcan

  $.extend(true, $.fn.dataTable.defaults, {
    orderCellsTop: true,
    order: [[ 1, 'desc' ]],
    pageLength: 100,
  });
  let table = $('.datatable-AddStudent:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection