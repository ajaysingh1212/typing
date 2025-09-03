<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MassDestroyAddMarkRequest;
use App\Http\Requests\StoreAddMarkRequest;
use App\Http\Requests\UpdateAddMarkRequest;
use App\Models\AddCourse;
use App\Models\AddMark;
use App\Models\AddStudent;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AddMarkController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('add_mark_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addMarks = AddMark::with(['select_enrollment_number', 'select_course', 'created_by'])->get();

        return view('admin.addMarks.index', compact('addMarks'));
    }

    public function create()
    {
        abort_if(Gate::denies('add_mark_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $select_enrollment_numbers = AddStudent::pluck('enrollment_number', 'id')->prepend(trans('global.pleaseSelect'), '');

        $select_courses = AddCourse::pluck('course_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.addMarks.create', compact('select_courses', 'select_enrollment_numbers'));
    }

    public function store(StoreAddMarkRequest $request)
    {
        $addMark = AddMark::create($request->all());

        return redirect()->route('admin.add-marks.index');
    }

    public function edit(AddMark $addMark)
    {
        abort_if(Gate::denies('add_mark_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $select_enrollment_numbers = AddStudent::pluck('enrollment_number', 'id')->prepend(trans('global.pleaseSelect'), '');

        $select_courses = AddCourse::pluck('course_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $addMark->load('select_enrollment_number', 'select_course', 'created_by');

        return view('admin.addMarks.edit', compact('addMark', 'select_courses', 'select_enrollment_numbers'));
    }

    public function update(UpdateAddMarkRequest $request, AddMark $addMark)
    {
        $addMark->update($request->all());

        return redirect()->route('admin.add-marks.index');
    }

    public function show(AddMark $addMark)
    {
        abort_if(Gate::denies('add_mark_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addMark->load('select_enrollment_number', 'select_course', 'created_by');

        return view('admin.addMarks.show', compact('addMark'));
    }

    public function destroy(AddMark $addMark)
    {
        abort_if(Gate::denies('add_mark_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addMark->delete();

        return back();
    }

    public function massDestroy(MassDestroyAddMarkRequest $request)
    {
        $addMarks = AddMark::find(request('ids'));

        foreach ($addMarks as $addMark) {
            $addMark->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
