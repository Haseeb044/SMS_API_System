<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register | Student Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top left, #e7f3ff 0%, #f4f6fb 40%, #eff9f7 100%);
        }
        .auth-card {
            max-width: 520px;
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
                <h1 class="h3 mb-1">Create your account</h1>
                <p class="mb-0 opacity-75">This calls the existing register API and logs you in right away.</p>
            </div>

            <form id="registerForm" class="vstack gap-3">
                <div>
                    <label class="form-label">Name</label>
                    <input type="text" class="form-control form-control-lg" id="name" required>
                </div>
                <div>
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control form-control-lg" id="email" required>
                </div>
                <div>
                    <label class="form-label">Password</label>
                    <input type="password" class="form-control form-control-lg" id="password" required minlength="8">
                </div>
                <div>
                    <label class="form-label">Confirm Password</label>
                    <input type="password" class="form-control form-control-lg" id="password_confirmation" required minlength="8">
                </div>
                <button class="btn btn-dark btn-lg w-100" type="submit">Sign Up</button>
                <div id="registerAlert" class="alert d-none mb-0"></div>
            </form>

            <div class="text-center mt-3 small text-muted">
                Already have an account? <a href="/login" class="text-decoration-none fw-semibold">Login</a>
            </div>
        </div>
    </div>

    <script>
        const tokenKey = 'sms_token';
        const alertBox = document.getElementById('registerAlert');

        if (localStorage.getItem(tokenKey)) {
            window.location.href = '/dashboard';
        }

        document.getElementById('registerForm').addEventListener('submit', async (event) => {
            event.preventDefault();
            alertBox.classList.add('d-none');

            const payload = {
                name: document.getElementById('name').value,
                email: document.getElementById('email').value,
                password: document.getElementById('password').value,
                password_confirmation: document.getElementById('password_confirmation').value,
            };

            try {
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(payload),
                });

                const payloadData = await response.json();

                if (!response.ok) {
                    throw payloadData;
                }

                localStorage.setItem(tokenKey, payloadData.data.token);
                window.location.href = '/dashboard';
            } catch (error) {
                const message = error?.errors
                    ? Object.values(error.errors).flat().join(' ')
                    : error?.message || 'Registration failed';

                alertBox.className = 'alert alert-danger';
                alertBox.textContent = message;
                alertBox.classList.remove('d-none');
            }
        });
    </script>
</body>
</html>