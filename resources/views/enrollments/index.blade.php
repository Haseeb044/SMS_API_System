@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="page-title fw-bold mb-1">Enrollments</h1>
            <p class="small-muted mb-0">Enroll a student into a course and review the current status.</p>
        </div>
    </div>

    <div class="surface p-4 mb-4">
        <form id="enrollmentForm" class="row g-3">
            <div class="col-md-4">
                <select id="studentSelect" class="form-select form-select-lg" required></select>
            </div>
            <div class="col-md-4">
                <select id="courseSelect" class="form-select form-select-lg" required></select>
            </div>
            <div class="col-md-2">
                <select id="statusSelect" class="form-select form-select-lg">
                    <option value="active">Active</option>
                    <option value="completed">Completed</option>
                    <option value="dropped">Dropped</option>
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-dark btn-lg w-100" type="submit">Enroll</button>
            </div>
        </form>
    </div>

    <div class="alert d-none mb-4" id="enrollmentAlert"></div>

    <div class="surface p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Enrolled</th>
                    <th></th>
                </tr>
                </thead>
                <tbody id="enrollmentsTable">
                <tr><td colspan="5" class="text-center text-muted py-4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const enrollmentAlert = document.getElementById('enrollmentAlert');

    function showEnrollmentAlert(message, variant = 'danger') {
        enrollmentAlert.className = `alert alert-${variant} mb-4`;
        enrollmentAlert.textContent = message;
        enrollmentAlert.classList.remove('d-none');
    }

    function clearEnrollmentAlert() {
        enrollmentAlert.classList.add('d-none');
    }

    async function loadEnrollmentPage() {
        if (!localStorage.getItem('sms_token')) {
            window.location.href = '/login';
            return;
        }

        try {
            const [students, courses, enrollments] = await Promise.all([
                apiFetch('/students'),
                apiFetch('/courses'),
                apiFetch('/enrollments'),
            ]);

            const studentList = unwrapCollection(students);
            const courseList = unwrapCollection(courses);
            const enrollmentList = unwrapCollection(enrollments);

            document.getElementById('studentSelect').innerHTML = studentList.map((student) => `
                <option value="${student.id}">${student.name}</option>
            `).join('') || '<option value="">No students available</option>';

            document.getElementById('courseSelect').innerHTML = courseList.map((course) => `
                <option value="${course.id}">${course.name}</option>
            `).join('') || '<option value="">No courses available</option>';

            document.getElementById('enrollmentsTable').innerHTML = enrollmentList.map((enrollment) => `
                <tr>
                    <td>${enrollment.student?.name ?? 'Unknown'}</td>
                    <td>${enrollment.course?.name ?? 'Unknown'}</td>
                    <td><span class="badge text-bg-${enrollment.status === 'active' ? 'success' : 'secondary'}">${enrollment.status}</span></td>
                    <td>${new Date(enrollment.enrolled_at).toLocaleDateString()}</td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-danger" type="button" data-action="delete-enrollment" data-id="${enrollment.id}">Remove</button>
                    </td>
                </tr>
            `).join('') || '<tr><td colspan="5" class="text-center text-muted py-4">No enrollments found.</td></tr>';

            clearEnrollmentAlert();
        } catch (error) {
            showEnrollmentAlert(normalizeValidationErrors(error), 'danger');
        }
    }

    document.getElementById('enrollmentForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        clearEnrollmentAlert();

        try {
            const response = await apiFetch('/enrollments', {
                method: 'POST',
                body: {
                    student_id: Number(document.getElementById('studentSelect').value),
                    course_id: Number(document.getElementById('courseSelect').value),
                    status: document.getElementById('statusSelect').value,
                },
            });

            showToast(response.message || 'Student enrolled successfully', 'success');
            loadEnrollmentPage();
        } catch (error) {
            showEnrollmentAlert(normalizeValidationErrors(error), 'danger');
        }
    });

    document.getElementById('enrollmentsTable').addEventListener('click', async (event) => {
        const button = event.target.closest('button[data-action="delete-enrollment"]');
        if (!button) return;

        if (!confirm('Remove this enrollment?')) return;

        try {
            const response = await apiFetch(`/enrollments/${button.dataset.id}`, { method: 'DELETE' });
            showToast(response.message || 'Enrollment removed', 'success');
            loadEnrollmentPage();
        } catch (error) {
            showEnrollmentAlert(normalizeValidationErrors(error), 'danger');
        }
    });

    loadEnrollmentPage();
</script>
@endpush