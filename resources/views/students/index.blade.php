@extends('layouts.app')

@section('content')
    <div class="d-flex flex-column flex-lg-row justify-content-between align-items-lg-end gap-3 mb-4">
        <div>
            <h1 class="page-title fw-bold mb-1">Students</h1>
            <p class="small-muted mb-0">Search, add, edit, and delete students through the API.</p>
        </div>
        <button class="btn btn-dark" id="addStudentBtn" data-bs-toggle="modal" data-bs-target="#studentModal">Add Student</button>
    </div>

    <div class="surface p-4 mb-4">
        <input type="search" class="form-control form-control-lg" id="studentSearch" placeholder="Search by name, email, or roll number">
    </div>

    <div class="alert d-none mb-4" id="studentAlert"></div>

    <div class="surface p-4">
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Roll No</th>
                    <th>Phone</th>
                    <th></th>
                </tr>
                </thead>
                <tbody id="studentsTable">
                <tr><td colspan="5" class="text-center text-muted py-4">Loading...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="modal fade" id="studentModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="studentModalTitle">Add Student</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form id="studentForm" class="row g-3">
                        <input type="hidden" id="studentId">
                        <div class="col-md-6"><input id="studentName" class="form-control" placeholder="Name" required></div>
                        <div class="col-md-6"><input id="studentEmail" type="email" class="form-control" placeholder="Email" required></div>
                        <div class="col-md-6"><input id="studentRoll" class="form-control" placeholder="Roll number" required></div>
                        <div class="col-md-6"><input id="studentPhone" class="form-control" placeholder="Phone"></div>
                        <div class="col-md-6"><input id="studentDob" type="date" class="form-control"></div>
                        <div class="col-12"><textarea id="studentAddress" class="form-control" rows="3" placeholder="Address"></textarea></div>
                        <div class="col-12 d-flex justify-content-end gap-2">
                            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-dark">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    let studentsCache = [];
    let editingStudentId = null;
    const studentModalElement = document.getElementById('studentModal');
    const studentModal = new bootstrap.Modal(studentModalElement);
    const studentAlert = document.getElementById('studentAlert');

    function resetStudentForm() {
        editingStudentId = null;
        document.getElementById('studentForm').reset();
        document.getElementById('studentModalTitle').textContent = 'Add Student';
        clearStudentAlert();
    }

    function showStudentAlert(message, variant = 'danger') {
        studentAlert.className = `alert alert-${variant} mb-4`;
        studentAlert.textContent = message;
        studentAlert.classList.remove('d-none');
    }

    function clearStudentAlert() {
        studentAlert.classList.add('d-none');
    }

    document.getElementById('addStudentBtn').addEventListener('click', resetStudentForm);
    studentModalElement.addEventListener('hidden.bs.modal', resetStudentForm);

    function studentRowTemplate(student) {
        return `
            <tr>
                <td>${student.name}</td>
                <td>${student.email}</td>
                <td>${student.roll_number}</td>
                <td>${student.phone ?? '-'}</td>
                <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary me-2" type="button" data-action="edit-student" data-student='${encodeURIComponent(JSON.stringify(student))}'>Edit</button>
                    <button class="btn btn-sm btn-outline-danger" type="button" data-action="delete-student" data-id="${student.id}">Delete</button>
                </td>
            </tr>
        `;
    }

    async function loadStudents() {
        if (!localStorage.getItem('sms_token')) {
            window.location.href = '/login';
            return;
        }

        try {
            const response = await apiFetch('/students');
            studentsCache = unwrapCollection(response);
            renderStudents(studentsCache);
            clearStudentAlert();
        } catch (error) {
            renderStudents([]);
            showStudentAlert(normalizeValidationErrors(error), 'danger');
        }
    }

    function renderStudents(items) {
        const html = items.map(studentRowTemplate).join('');

        document.getElementById('studentsTable').innerHTML = html || '<tr><td colspan="5" class="text-center text-muted py-4">No students found.</td></tr>';
    }

    document.getElementById('studentSearch').addEventListener('input', (event) => {
        const term = event.target.value.toLowerCase();
        const filtered = studentsCache.filter((student) =>
            [student.name, student.email, student.roll_number].some((value) => value?.toLowerCase().includes(term))
        );
        renderStudents(filtered);
    });

    document.getElementById('studentForm').addEventListener('submit', async (event) => {
        event.preventDefault();
        clearStudentAlert();

        const payload = {
            name: document.getElementById('studentName').value,
            email: document.getElementById('studentEmail').value,
            roll_number: document.getElementById('studentRoll').value,
            phone: document.getElementById('studentPhone').value,
            date_of_birth: document.getElementById('studentDob').value,
            address: document.getElementById('studentAddress').value,
        };

        try {
            const response = await apiFetch(editingStudentId ? `/students/${editingStudentId}` : '/students', {
                method: editingStudentId ? 'PUT' : 'POST',
                body: payload,
            });

            studentModal.hide();
            resetStudentForm();
            showToast(response.message || 'Saved successfully', 'success');
            loadStudents();
        } catch (error) {
            showStudentAlert(normalizeValidationErrors(error), 'danger');
        }
    });

    document.getElementById('studentsTable').addEventListener('click', async (event) => {
        const button = event.target.closest('button[data-action]');
        if (!button) return;

        const action = button.dataset.action;

        if (action === 'edit-student') {
            const student = JSON.parse(decodeURIComponent(button.dataset.student));
            editingStudentId = student.id;
            document.getElementById('studentName').value = student.name;
            document.getElementById('studentEmail').value = student.email;
            document.getElementById('studentRoll').value = student.roll_number;
            document.getElementById('studentPhone').value = student.phone ?? '';
            document.getElementById('studentDob').value = student.date_of_birth ?? '';
            document.getElementById('studentAddress').value = student.address ?? '';
            document.getElementById('studentModalTitle').textContent = 'Edit Student';
            clearStudentAlert();
            studentModal.show();
            return;
        }

        if (action === 'delete-student') {
            const id = button.dataset.id;
            if (!confirm('Delete this student?')) return;

            try {
                const response = await apiFetch(`/students/${id}`, { method: 'DELETE' });
                showToast(response.message || 'Student deleted', 'success');
                loadStudents();
            } catch (error) {
                showStudentAlert(normalizeValidationErrors(error), 'danger');
            }
        }
    }

    loadStudents();
</script>
@endpush