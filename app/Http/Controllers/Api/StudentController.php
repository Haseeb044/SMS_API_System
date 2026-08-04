<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\JsonResponse;

class StudentController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->successResponse(
            StudentResource::collection(Student::query()->latest()->get()),
            'Students retrieved successfully'
        );
    }

    public function store(StoreStudentRequest $request): JsonResponse
    {
        $student = Student::query()->create($request->validated());

        return $this->successResponse(
            new StudentResource($student),
            'Student created successfully',
            201
        );
    }

    public function show(Student $student): JsonResponse
    {
        return $this->successResponse(
            new StudentResource($student),
            'Student retrieved successfully'
        );
    }

    public function update(UpdateStudentRequest $request, Student $student): JsonResponse
    {
        $student->update($request->validated());

        return $this->successResponse(
            new StudentResource($student->refresh()),
            'Student updated successfully'
        );
    }

    public function destroy(Student $student): JsonResponse
    {
        $student->delete();

        return $this->successResponse(null, 'Student deleted successfully');
    }
}