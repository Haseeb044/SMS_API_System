<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Student Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, #e7f3ff 0%, #f4f6fb 40%, #eff9f7 100%);
        }
        .auth-card {
            max-width: 440px;
            border-radius: 24px;
            box-shadow: 0 20px 70px rgba(15, 23, 42, 0.12);
        }
        .accent {
            background: linear-gradient(135deg, #0f766e, #155e75);
        }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center p-3">
    <div class="card auth-card border-0 w-100">
        <div class="card-body p-4 p-md-5">
            <div class="accent rounded-4 text-white p-4 mb-4">
                <div class="fw-semibold text-uppercase small opacity-75">Student Management System</div>
                <h1 class="h3 mb-1">Sign in to the dashboard</h1>
                <p class="mb-0 opacity-75">Use your API credentials to access students, courses, and enrollments.</p>
            </div>

            <form id="loginForm" class="vstack gap-3">
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control form-control-lg" id="email" required>
                </div>
                <div>
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control form-control-lg" id="password" required>
                </div>
                <button class="btn btn-dark btn-lg w-100" type="submit">Login</button>
                <div id="loginAlert" class="alert d-none mb-0"></div>
            </form>

            <div class="text-center mt-3 small text-muted">
                New here? <a href="/register" class="text-decoration-none fw-semibold">Create an account</a>
            </div>
        </div>
    </div>

    <script>
        const tokenKey = 'sms_token';
        const alertBox = document.getElementById('loginAlert');

        if (localStorage.getItem(tokenKey)) {
            window.location.href = '/dashboard';
        }

        document.getElementById('loginForm').addEventListener('submit', async (event) => {
            event.preventDefault();
            alertBox.classList.add('d-none');

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        email: document.getElementById('email').value,
                        password: document.getElementById('password').value,
                    }),
                });

                const payload = await response.json();

                if (!response.ok) {
                    throw payload;
                }

                localStorage.setItem(tokenKey, payload.data.token);
                window.location.href = '/dashboard';
            } catch (error) {
                alertBox.className = 'alert alert-danger';
                alertBox.textContent = error.message || 'Login failed';
                alertBox.classList.remove('d-none');
            }
        });
    </script>
</body>
</html>