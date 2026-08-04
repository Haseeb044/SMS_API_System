<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Http\Resources\CourseResource;
use App\Models\Course;
use Illuminate\Http\JsonResponse;

class CourseController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->successResponse(
            CourseResource::collection(Course::query()->with('students')->latest()->get()),
            'Courses retrieved successfully'
        );
    }

    public function store(StoreCourseRequest $request): JsonResponse
    {
        $course = Course::query()->create($request->validated());

        return $this->successResponse(new CourseResource($course), 'Course created successfully', 201);
    }

    public function show(Course $course): JsonResponse
    {
        $course->load('students');

        return $this->successResponse(new CourseResource($course), 'Course retrieved successfully');
    }

    public function update(UpdateCourseRequest $request, Course $course): JsonResponse
    {
        $course->update($request->validated());

        return $this->successResponse(new CourseResource($course->refresh()), 'Course updated successfully');
    }

    public function destroy(Course $course): JsonResponse
    {
        $course->delete();

        return $this->successResponse(null, 'Course deleted successfully');
    }
}