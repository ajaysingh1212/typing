<div class="m-3">
    @can('add_mark_create')
        <div style="margin-bottom: 10px;" class="row">
            <div class="col-lg-12">
                <a class="btn btn-success" href="{{ route('admin.add-marks.create') }}">
                    {{ trans('global.add') }} {{ trans('cruds.addMark.title_singular') }}
                </a>
            </div>
        </div>
    @endcan
    <div class="card">
        <div class="card-header">
            {{ trans('cruds.addMark.title_singular') }} {{ trans('global.list') }}
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class=" table table-bordered table-striped table-hover datatable datatable-selectEnrollmentNumberAddMarks">
                    <thead>
                        <tr>
                            <th width="10">

                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.id') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.select_enrollment_number') }}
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
                                {{ trans('cruds.addStudent.fields.contact_number') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.select_course') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.english_typing_speed') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.hindi_typing_speed') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.typing_accuracy') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.english_short_hand_speed') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.hindi_short_hand_speed') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.shorthand_accuracy') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.session_from') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.session_to') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.exam_date') }}
                            </th>
                            <th>
                                {{ trans('cruds.addMark.fields.issue_date') }}
                            </th>
                            <th>
                                &nbsp;
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($addMarks as $key => $addMark)
                            <tr data-entry-id="{{ $addMark->id }}">
                                <td>

                                </td>
                                <td>
                                    {{ $addMark->id ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->select_enrollment_number->enrollment_number ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->select_enrollment_number->full_name ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->select_enrollment_number->father_name ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->select_enrollment_number->husband_name ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->select_enrollment_number->mother_name ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->select_enrollment_number->contact_number ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->select_course->course_name ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->english_typing_speed ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->hindi_typing_speed ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->typing_accuracy ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->english_short_hand_speed ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->hindi_short_hand_speed ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->shorthand_accuracy ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->session_from ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->session_to ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->exam_date ?? '' }}
                                </td>
                                <td>
                                    {{ $addMark->issue_date ?? '' }}
                                </td>
                                <td>
                                    @can('add_mark_show')
                                        <a class="btn btn-xs btn-primary" href="{{ route('admin.add-marks.show', $addMark->id) }}">
                                            {{ trans('global.view') }}
                                        </a>
                                    @endcan

                                    @can('add_mark_edit')
                                        <a class="btn btn-xs btn-info" href="{{ route('admin.add-marks.edit', $addMark->id) }}">
                                            {{ trans('global.edit') }}
                                        </a>
                                    @endcan

                                    @can('add_mark_delete')
                                        <form action="{{ route('admin.add-marks.destroy', $addMark->id) }}" method="POST" onsubmit="return confirm('{{ trans('global.areYouSure') }}');" style="display: inline-block;">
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
</div>
@section('scripts')
@parent
<script>
    $(function () {
  let dtButtons = $.extend(true, [], $.fn.dataTable.defaults.buttons)
@can('add_mark_delete')
  let deleteButtonTrans = '{{ trans('global.datatables.delete') }}'
  let deleteButton = {
    text: deleteButtonTrans,
    url: "{{ route('admin.add-marks.massDestroy') }}",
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
  let table = $('.datatable-selectEnrollmentNumberAddMarks:not(.ajaxTable)').DataTable({ buttons: dtButtons })
  $('a[data-toggle="tab"]').on('shown.bs.tab click', function(e){
      $($.fn.dataTable.tables(true)).DataTable()
          .columns.adjust();
  });
  
})

</script>
@endsection