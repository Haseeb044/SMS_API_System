# Student Management System API

Laravel 12 REST API for students, courses, enrollments, and Sanctum-based authentication.

## Setup

1. Open phpMyAdmin at `http://localhost/phpmyadmin`.
2. Click **New**.
3. Create a database named `student_management_system`.
4. Choose collation `utf8mb4_unicode_ci` and click **Create**.
5. Make sure MySQL is running in XAMPP/WAMP/Laragon.
6. Confirm `.env` uses:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=student_management_system
DB_USERNAME=root
DB_PASSWORD=
```

7. Run:

```bash
php artisan migrate:fresh --seed
```

8. Start the app:

```bash
php artisan serve
```

## API Endpoints

- `POST /api/register`
- `POST /api/login`
- `POST /api/logout`
- `GET /api/me`
- `GET|POST|PUT|DELETE /api/students`
- `GET|POST|PUT|DELETE /api/courses`
- `GET|POST|DELETE /api/enrollments`

Protected routes require:

```http
Authorization: Bearer <token>
Accept: application/json
```

## Testing

Run the feature suite with:

```bash
php artisan test
```

## What to Demo

- Login with `POST /api/login`.
- Copy the bearer token from the response.
- Use that token in Postman for students, courses, and enrollments.
- Verify seeded data appears after `migrate:fresh --seed`.
