<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\MassDestroyAddStudentRequest;
use App\Http\Requests\StoreAddStudentRequest;
use App\Http\Requests\UpdateAddStudentRequest;
use App\Models\AddCourse;
use App\Models\AddStudent;
use Gate;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\Response;

class AddStudentController extends Controller
{
    use MediaUploadingTrait;

    public function index()
    {
        abort_if(Gate::denies('add_student_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addStudents = AddStudent::with(['select_course', 'created_by', 'media'])->get();

        return view('admin.addStudents.index', compact('addStudents'));
    }

    public function create()
    {
        abort_if(Gate::denies('add_student_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $select_courses = AddCourse::pluck('course_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.addStudents.create', compact('select_courses'));
    }

    public function store(StoreAddStudentRequest $request)
    {
        $addStudent = AddStudent::create($request->all());

        if ($request->input('profile_photo', false)) {
            $addStudent->addMedia(storage_path('tmp/uploads/' . basename($request->input('profile_photo'))))->toMediaCollection('profile_photo');
        }

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $addStudent->id]);
        }

        return redirect()->route('admin.add-students.index');
    }

    public function edit(AddStudent $addStudent)
    {
        abort_if(Gate::denies('add_student_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $select_courses = AddCourse::pluck('course_name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $addStudent->load('select_course', 'created_by');

        return view('admin.addStudents.edit', compact('addStudent', 'select_courses'));
    }

    public function update(UpdateAddStudentRequest $request, AddStudent $addStudent)
    {
        $addStudent->update($request->all());

        if ($request->input('profile_photo', false)) {
            if (! $addStudent->profile_photo || $request->input('profile_photo') !== $addStudent->profile_photo->file_name) {
                if ($addStudent->profile_photo) {
                    $addStudent->profile_photo->delete();
                }
                $addStudent->addMedia(storage_path('tmp/uploads/' . basename($request->input('profile_photo'))))->toMediaCollection('profile_photo');
            }
        } elseif ($addStudent->profile_photo) {
            $addStudent->profile_photo->delete();
        }

        return redirect()->route('admin.add-students.index');
    }

    public function show(AddStudent $addStudent)
    {
        abort_if(Gate::denies('add_student_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addStudent->load('select_course', 'created_by', 'selectEnrollmentNumberAddMarks');

        return view('admin.addStudents.show', compact('addStudent'));
    }

    public function destroy(AddStudent $addStudent)
    {
        abort_if(Gate::denies('add_student_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addStudent->delete();

        return back();
    }

    public function massDestroy(MassDestroyAddStudentRequest $request)
    {
        $addStudents = AddStudent::find(request('ids'));

        foreach ($addStudents as $addStudent) {
            $addStudent->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        abort_if(Gate::denies('add_student_create') && Gate::denies('add_student_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $model         = new AddStudent();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
