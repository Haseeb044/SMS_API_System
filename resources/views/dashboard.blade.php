@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="page-title fw-bold mb-1">Dashboard</h1>
            <p class="small-muted mb-0">Live overview pulled from the same API used in Postman.</p>
        </div>
        <a href="/students" class="btn btn-dark">Manage Students</a>
    </div>

    <div class="row g-3 mb-4" id="statsRow">
        <div class="col-md-4">
            <div class="surface stat-card p-4">
                <div class="small-muted text-uppercase small">Total Students</div>
                <div class="display-6 fw-bold" id="studentCount">-</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="surface stat-card p-4">
                <div class="small-muted text-uppercase small">Total Courses</div>
                <div class="display-6 fw-bold" id="courseCount">-</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="surface stat-card p-4">
                <div class="small-muted text-uppercase small">Recent Enrollments</div>
                <div class="display-6 fw-bold" id="enrollmentCount">-</div>
            </div>
        </div>
    </div>

    <div class="surface p-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h5 mb-0">Recent enrollments</h2>
            <span class="badge text-bg-light">API powered</span>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Student</th>
                    <th>Course</th>
                    <th>Status</th>
                    <th>Enrolled</th>
                </tr>
                </thead>
                <tbody id="recentEnrollments">
                <tr><td colspan="4" class="text-center text-muted py-4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    async function loadDashboard() {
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

            document.getElementById('studentCount').textContent = studentList.length;
            document.getElementById('courseCount').textContent = courseList.length;
            document.getElementById('enrollmentCount').textContent = enrollmentList.length;

            const rows = enrollmentList.slice(0, 5).map((enrollment) => `
                <tr>
                    <td>${enrollment.student?.name ?? 'Unknown'}</td>
                    <td>${enrollment.course?.name ?? 'Unknown'}</td>
                    <td><span class="badge text-bg-success">${enrollment.status}</span></td>
                    <td>${new Date(enrollment.enrolled_at).toLocaleDateString()}</td>
                </tr>
            `).join('');

            document.getElementById('recentEnrollments').innerHTML = rows || '<tr><td colspan="4" class="text-center text-muted py-4">No enrollments yet.</td></tr>';
        } catch (error) {
            document.getElementById('recentEnrollments').innerHTML = '<tr><td colspan="4" class="text-center text-danger py-4">Failed to load dashboard data.</td></tr>';
        }
    }

    loadDashboard();
</script>
@endpush