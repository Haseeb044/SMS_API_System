@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="page-title fw-bold mb-1">Courses</h1>
            <p class="small-muted mb-0">Create courses and inspect the enrolled students for each one.</p>
        </div>
        <button class="btn btn-dark" id="addCourseBtn" data-bs-toggle="modal" data-bs-target="#courseModal">Add Course</button>
    </div>

    <div class="alert d-none mb-4" id="courseAlert"></div>

    <div class="surface p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Code</th>
                    <th>Credit Hours</th>
                    <th></th>
                </tr>
                </thead>
                <tbody id="coursesTable">
                <tr><td colspan="4" class="text-center text-muted py-4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="courseModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="courseModalTitle">Add Course</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="courseForm" class="row g-3">
                        <input type="hidden" id="courseId">
                        <div class="col-md-6"><input id="courseName" class="form-control" placeholder="Course name" required></div>
                        <div class="col-md-6"><input id="courseCode" class="form-control" placeholder="Code" required></div>
                        <div class="col-md-6"><input id="courseCreditHours" type="number" class="form-control" placeholder="Credit hours" value="3" required></div>
                        <div class="col-12"><textarea id="courseDescription" class="form-control" rows="3" placeholder="Description"></textarea></div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-dark">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="courseDetailModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title mb-1" id="courseDetailTitle">Course details</h5>
                        <div class="small-muted small" id="courseDetailMeta"></div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="courseDetailBody">
                    <div class="text-muted text-center py-5">Loading...</div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let coursesCache = [];
    let editingCourseId = null;
    const courseModalElement = document.getElementById('courseModal');
    const courseModal = new bootstrap.Modal(courseModalElement);
    const courseDetailModal = new bootstrap.Modal(document.getElementById('courseDetailModal'));
    const courseAlert = document.getElementById('courseAlert');

    function resetCourseForm() {
        editingCourseId = null;
        document.getElementById('courseForm').reset();
        document.getElementById('courseCreditHours').value = 3;
        document.getElementById('courseModalTitle').textContent = 'Add Course';
        clearCourseAlert();
    }

    function showCourseAlert(message, variant = 'danger') {
        courseAlert.className = `alert alert-${variant} mb-4`;
        courseAlert.textContent = message;
        courseAlert.classList.remove('d-none');
    }

    function clearCourseAlert() {
        courseAlert.classList.add('d-none');
    }

    document.getElementById('addCourseBtn').addEventListener('click', resetCourseForm);
    courseModalElement.addEventListener('hidden.bs.modal', resetCourseForm);

    function courseRowTemplate(course) {
        return `
            <tr>
                <td>${course.name}</td>
                <td>${course.code}</td>
                <td>${course.credit_hours}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-secondary me-2" type="button" data-action="view-course" data-id="${course.id}">View</button>
                    <button class="btn btn-sm btn-outline-primary me-2" type="button" data-action="edit-course" data-course='${encodeURIComponent(JSON.stringify(course))}'>Edit</button>
                    <button class="btn btn-sm btn-outline-danger" type="button" data-action="delete-course" data-id="${course.id}">Delete</button>
                </td>
            </tr>
        `;
    }

    async function loadCourses() {
        if (!localStorage.getItem('sms_token')) {
            window.location.href = '/login';
            return;
        }

        try {
            const response = await apiFetch('/courses');
            coursesCache = unwrapCollection(response);
            renderCourses(coursesCache);
            clearCourseAlert();
        } catch (error) {
            renderCourses([]);
            showCourseAlert(normalizeValidationErrors(error), 'danger');
        }
    }

    function renderCourses(items) {
        document.getElementById('coursesTable').innerHTML = items.map(courseRowTemplate).join('') || '<tr><td colspan="4" class="text-center text-muted py-4">No courses found.</td></tr>';
    }

    document.getElementById('courseForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        clearCourseAlert();

        const payload = {
            name: document.getElementById('courseName').value,
            code: document.getElementById('courseCode').value,
            credit_hours: Number(document.getElementById('courseCreditHours').value),
            description: document.getElementById('courseDescription').value,
        };

        try {
            const response = await apiFetch(editingCourseId ? `/courses/${editingCourseId}` : '/courses', {
                method: editingCourseId ? 'PUT' : 'POST',
                body: payload,
            });

            courseModal.hide();
            resetCourseForm();
            showToast(response.message || 'Saved successfully', 'success');
            loadCourses();
        } catch (error) {
            showCourseAlert(normalizeValidationErrors(error), 'danger');
        }
    });

    document.getElementById('coursesTable').addEventListener('click', async (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const action = button.dataset.action;

        if (action === 'edit-course') {
            const course = JSON.parse(decodeURIComponent(button.dataset.course));
            editingCourseId = course.id;
            document.getElementById('courseName').value = course.name;
            document.getElementById('courseCode').value = course.code;
            document.getElementById('courseCreditHours').value = course.credit_hours;
            document.getElementById('courseDescription').value = course.description ?? '';
            document.getElementById('courseModalTitle').textContent = 'Edit Course';
            clearCourseAlert();
            courseModal.show();
            return;
        }

        if (action === 'delete-course') {
            const id = button.dataset.id;
            if (!confirm('Delete this course?')) return;

            try {
                const response = await apiFetch(`/courses/${id}`, { method: 'DELETE' });
                showToast(response.message || 'Course deleted', 'success');
                loadCourses();
            } catch (error) {
                showCourseAlert(normalizeValidationErrors(error), 'danger');
            }
            return;
        }

        if (action === 'view-course') {
            const id = button.dataset.id;
            const response = await apiFetch(`/courses/${id}`);
            const course = unwrapItem(response);
            document.getElementById('courseDetailTitle').textContent = course.name;
            document.getElementById('courseDetailMeta').textContent = `${course.code} • ${course.credit_hours} credit hours`;

            const students = course.students ?? [];
            document.getElementById('courseDetailBody').innerHTML = students.length
                ? `
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Roll No</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${students.map((student) => `
                                    <tr>
                                        <td>${student.name}</td>
                                        <td>${student.email}</td>
                                        <td>${student.roll_number}</td>
                                        <td><span class="badge text-bg-primary">${student.pivot?.status ?? 'active'}</span></td>
                                    </tr>
                                `).join('')}
                            </tbody>
                        </table>
                    </div>
                `
                : '<div class="text-muted text-center py-5">No students are enrolled in this course yet.</div>';
            courseDetailModal.show();
        }
    }

    loadCourses();
</script>
@endpush