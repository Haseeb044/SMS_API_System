<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Resources\EnrollmentResource;
use App\Models\Enrollment;
use Illuminate\Http\JsonResponse;

class EnrollmentController extends Controller
{
    public function index(): JsonResponse
    {
        return $this->successResponse(
            EnrollmentResource::collection(Enrollment::query()->with(['student', 'course'])->latest()->get()),
            'Enrollments retrieved successfully'
        );
    }

    public function store(StoreEnrollmentRequest $request): JsonResponse
    {
        $enrollment = Enrollment::query()->create([
            'student_id' => $request->validated('student_id'),
            'course_id' => $request->validated('course_id'),
            'enrolled_at' => now(),
            'status' => $request->validated('status', 'active'),
        ]);

        return $this->successResponse(
            new EnrollmentResource($enrollment->load(['student', 'course'])),
            'Student enrolled successfully',
            201
        );
    }

    public function show(Enrollment $enrollment): JsonResponse
    {
        return $this->successResponse(
            new EnrollmentResource($enrollment->load(['student', 'course'])),
            'Enrollment retrieved successfully'
        );
    }

    public function destroy(Enrollment $enrollment): JsonResponse
    {
        $enrollment->delete();

        return $this->successResponse(null, 'Enrollment removed successfully');
    }
}