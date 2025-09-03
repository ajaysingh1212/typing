<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\MediaUploadingTrait;
use App\Http\Requests\MassDestroyAddCourseRequest;
use App\Http\Requests\StoreAddCourseRequest;
use App\Http\Requests\UpdateAddCourseRequest;
use App\Models\AddCourse;
use Gate;
use Illuminate\Http\Request;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Symfony\Component\HttpFoundation\Response;

class AddCourseController extends Controller
{
    use MediaUploadingTrait;

    public function index()
    {
        abort_if(Gate::denies('add_course_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addCourses = AddCourse::with(['created_by'])->get();

        return view('admin.addCourses.index', compact('addCourses'));
    }

    public function create()
    {
        abort_if(Gate::denies('add_course_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.addCourses.create');
    }

    public function store(StoreAddCourseRequest $request)
    {
        $addCourse = AddCourse::create($request->all());

        if ($media = $request->input('ck-media', false)) {
            Media::whereIn('id', $media)->update(['model_id' => $addCourse->id]);
        }

        return redirect()->route('admin.add-courses.index');
    }

    public function edit(AddCourse $addCourse)
    {
        abort_if(Gate::denies('add_course_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addCourse->load('created_by');

        return view('admin.addCourses.edit', compact('addCourse'));
    }

    public function update(UpdateAddCourseRequest $request, AddCourse $addCourse)
    {
        $addCourse->update($request->all());

        return redirect()->route('admin.add-courses.index');
    }

    public function show(AddCourse $addCourse)
    {
        abort_if(Gate::denies('add_course_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addCourse->load('created_by');

        return view('admin.addCourses.show', compact('addCourse'));
    }

    public function destroy(AddCourse $addCourse)
    {
        abort_if(Gate::denies('add_course_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $addCourse->delete();

        return back();
    }

    public function massDestroy(MassDestroyAddCourseRequest $request)
    {
        $addCourses = AddCourse::find(request('ids'));

        foreach ($addCourses as $addCourse) {
            $addCourse->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }

    public function storeCKEditorImages(Request $request)
    {
        abort_if(Gate::denies('add_course_create') && Gate::denies('add_course_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $model         = new AddCourse();
        $model->id     = $request->input('crud_id', 0);
        $model->exists = true;
        $media         = $model->addMediaFromRequest('upload')->toMediaCollection('ck-media');

        return response()->json(['id' => $media->id, 'url' => $media->getUrl()], Response::HTTP_CREATED);
    }
}
