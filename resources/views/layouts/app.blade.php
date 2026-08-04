<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }} | Student Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        :root {
            --bg: #f4f6fb;
            --surface: #ffffff;
            --ink: #172033;
            --muted: #667085;
            --accent: #0f766e;
            --accent-2: #155e75;
            --border: #e5e7eb;
        }
        body {
            background: radial-gradient(circle at top, #eef7f6 0%, #f4f6fb 40%, #edf1f7 100%);
            color: var(--ink);
        }
        .shell {
            min-height: 100vh;
        }
        .sidebar {
            width: 280px;
            background: rgba(255,255,255,0.86);
            backdrop-filter: blur(18px);
            border-right: 1px solid var(--border);
        }
        .brand-mark {
            width: 40px;
            height: 40px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            box-shadow: 0 12px 28px rgba(15, 118, 110, 0.24);
        }
        .surface {
            background: rgba(255,255,255,0.92);
            border: 1px solid rgba(229,231,235,0.9);
            box-shadow: 0 18px 50px rgba(15, 23, 42, 0.06);
            border-radius: 22px;
        }
        .nav-pills .nav-link {
            color: var(--muted);
            border-radius: 14px;
        }
        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, var(--accent), var(--accent-2));
            box-shadow: 0 12px 25px rgba(15, 118, 110, 0.22);
        }
        .hero-card {
            background: linear-gradient(135deg, #ffffff 0%, #f8fffe 100%);
        }
        .stat-card {
            border: 1px solid rgba(229,231,235,0.85);
        }
        .table > :not(caption) > * > * {
            vertical-align: middle;
        }
        .page-title {
            letter-spacing: -0.03em;
        }
        .small-muted {
            color: var(--muted);
        }
    </style>
</head>
<body>
@php
    $currentPath = request()->path();
@endphp
<div class="shell d-flex">
    <aside class="sidebar d-none d-lg-flex flex-column p-4">
        <div class="d-flex align-items-center gap-3 mb-4">
            <div class="brand-mark"></div>
            <div>
                <div class="fw-bold">Student Management</div>
                <div class="small-muted small">Laravel REST dashboard</div>
            </div>
        </div>
        <div class="nav nav-pills flex-column gap-2 mb-auto">
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard"><i class="fa-solid fa-chart-line me-2"></i>Dashboard</a>
            <a class="nav-link {{ request()->is('students*') ? 'active' : '' }}" href="/students"><i class="fa-solid fa-user-graduate me-2"></i>Students</a>
            <a class="nav-link {{ request()->is('courses*') ? 'active' : '' }}" href="/courses"><i class="fa-solid fa-book me-2"></i>Courses</a>
            <a class="nav-link {{ request()->is('enrollments*') ? 'active' : '' }}" href="/enrollments"><i class="fa-solid fa-list-check me-2"></i>Enrollments</a>
        </div>
        <button class="btn btn-outline-danger mt-4" id="logoutBtn"><i class="fa-solid fa-right-from-bracket me-2"></i>Logout</button>
    </aside>

    <main class="flex-grow-1 p-3 p-lg-4">
        <div class="d-lg-none mb-3">
            <div class="surface p-3 d-flex align-items-center justify-content-between">
                <div>
                    <div class="fw-bold">Student Management</div>
                    <div class="small-muted small">Laravel REST dashboard</div>
                </div>
                <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNav">Menu</button>
            </div>
        </div>
        <div class="container-fluid">
            @yield('content')
        </div>
    </main>
</div>

<div class="offcanvas offcanvas-start" tabindex="-1" id="mobileNav">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Navigation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body">
        <div class="nav nav-pills flex-column gap-2">
            <a class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}" href="/dashboard">Dashboard</a>
            <a class="nav-link {{ request()->is('students*') ? 'active' : '' }}" href="/students">Students</a>
            <a class="nav-link {{ request()->is('courses*') ? 'active' : '' }}" href="/courses">Courses</a>
            <a class="nav-link {{ request()->is('enrollments*') ? 'active' : '' }}" href="/enrollments">Enrollments</a>
        </div>
    </div>
</div>

<div class="toast-container position-fixed top-0 end-0 p-3" id="toastContainer" style="z-index: 1080;"></div>

<script>
    const apiBase = '/api';
    const tokenKey = 'sms_token';

    function getToken() {
        return localStorage.getItem(tokenKey);
    }

    function setToken(token) {
        localStorage.setItem(tokenKey, token);
    }

    function clearToken() {
        localStorage.removeItem(tokenKey);
    }

    function showToast(message, variant = 'success') {
        const container = document.getElementById('toastContainer');
        if (!container) return;

        const toastId = `toast-${Date.now()}`;
        const toastMarkup = `
            <div id="${toastId}" class="toast align-items-center text-bg-${variant} border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">${message}</div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', toastMarkup);
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, { delay: 2800 });
        toast.show();
        toastElement.addEventListener('hidden.bs.toast', () => toastElement.remove());
    }

    function showInlineAlert(targetId, message, variant = 'danger') {
        const target = document.getElementById(targetId);
        if (!target) return;

        target.className = `alert alert-${variant}`;
        target.textContent = message;
        target.classList.remove('d-none');
    }

    function hideInlineAlert(targetId) {
        const target = document.getElementById(targetId);
        if (!target) return;
        target.classList.add('d-none');
    }

    function unwrapCollection(payload) {
        return payload?.data?.data ?? payload?.data ?? [];
    }

    function unwrapItem(payload) {
        return payload?.data?.data ?? payload?.data ?? null;
    }

    function normalizeValidationErrors(payload) {
        return payload?.errors ? Object.values(payload.errors).flat().join(' ') : payload?.message || 'Request failed';
    }

    async function apiFetch(path, options = {}) {
        const headers = {
            Accept: 'application/json',
            ...(options.headers || {}),
        };

        const token = getToken();
        if (token) {
            headers.Authorization = `Bearer ${token}`;
        }

        if (options.body && !(options.body instanceof FormData)) {
            headers['Content-Type'] = 'application/json';
        }

        const response = await fetch(`${apiBase}${path}`, {
            ...options,
            headers,
            body: options.body && !(options.body instanceof FormData) ? JSON.stringify(options.body) : options.body,
        });

        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            throw data;
        }

        return data;
    }

    document.getElementById('logoutBtn')?.addEventListener('click', async () => {
        try {
            await apiFetch('/logout', { method: 'POST' });
        } catch (error) {
            // ignore logout failures and clear client state anyway
        }
        clearToken();
        window.location.href = '/login';
    });

    window.showToast = showToast;
    window.showInlineAlert = showInlineAlert;
    window.hideInlineAlert = hideInlineAlert;
    window.unwrapCollection = unwrapCollection;
    window.unwrapItem = unwrapItem;
    window.normalizeValidationErrors = normalizeValidationErrors;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>