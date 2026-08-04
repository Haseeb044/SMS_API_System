# How This Project Works

This project is a Laravel 12 student management system built as a REST API first application with a Blade dashboard on top.

## Laravel Project Structure

What it is: Laravel’s standard folder layout for separating HTTP routes, controllers, models, migrations, views, and tests.

Why we used it: It keeps responsibilities separated, which makes the app easier to learn, debug, and extend.

Where it lives: `routes/`, `app/Http/Controllers/`, `app/Models/`, `database/migrations/`, `database/seeders/`, `resources/views/`, `tests/`.

How it works: A request enters through a route, a controller handles the logic, the controller talks to a model, and the model reads or writes the database.

Example: `routes/api.php` sends `GET /api/students` to `App\Http\Controllers\Api\StudentController@index`, which loads `App\Models\Student` records and returns JSON.

## Eloquent ORM & Migrations

What it is: Eloquent is Laravel’s database layer that lets you work with tables as PHP models.

Why we used it: It removes the need to write raw SQL for common CRUD and relationship tasks.

Where it lives: `app/Models/`, `database/migrations/`.

How it works: A migration defines the table structure and Eloquent maps that table to a model.

Example: `create_students_table` creates the `students` table, and `Student::query()->create(...)` inserts a record into it.

## Form Request Validation

What it is: A dedicated request class that validates incoming HTTP data before controller code runs.

Why we used it: It keeps controllers thin and makes validation reusable and easier to test.

Where it lives: `app/Http/Requests/`.

How it works: Laravel calls `rules()` automatically. If validation fails, it returns a `422` response with field errors.

Example: `StoreStudentRequest` requires `name`, `email`, and `roll_number`, and prevents duplicate emails.

## API Resources

What it is: A transformer that controls the JSON shape returned by the API.

Why we used it: It prevents leaking internal fields and keeps the response format consistent.

Where it lives: `app/Http/Resources/`.

How it works: The resource converts a model into a clean JSON array.

Example: `StudentResource` returns only `id`, `name`, `email`, `roll_number`, `phone`, `date_of_birth`, and timestamps.

## Laravel Sanctum & Token Auth

What it is: Sanctum is Laravel’s lightweight token authentication system.

Why we used it: It gives us simple bearer token auth for Postman and the web dashboard without building a custom auth system.

Where it lives: `app/Models/User.php`, `routes/api.php`, `bootstrap/app.php`, `database/migrations/2026_08_03_000001_create_personal_access_tokens_table.php`.

How it works: The user logs in, the API creates a personal access token, the client sends that token in the `Authorization` header, and `auth:sanctum` verifies it on protected routes.

Example: `POST /api/login` returns a token, and `GET /api/students` only works when the token is sent.

## Eloquent Relationships

What it is: Model-to-model links such as one-to-many and many-to-many.

Why we used it: Students can enroll in multiple courses, and each course can have many students.

Where it lives: `app/Models/Student.php`, `app/Models/Course.php`, `app/Models/Enrollment.php`.

How it works: `belongsToMany` uses the `enrollments` table as the pivot table.

Example: `$student->courses()` returns all courses a student is enrolled in, including pivot data like `status` and `enrolled_at`.

## Exception Handling & HTTP Status Codes

What it is: Centralized logic that turns errors into predictable JSON responses.

Why we used it: API clients should never get HTML error pages or random stack traces.

Where it lives: `bootstrap/app.php` in the exception configuration.

How it works: Laravel catches exceptions and the render callback converts them into JSON with the correct status code.

Example: A missing student returns `404` with `Student not found`, and bad input returns `422` with field errors.

## Middleware & Route Protection

What it is: Middleware is code that runs before the controller.

Why we used it: It protects sensitive endpoints and makes sure only authenticated requests can access them.

Where it lives: `routes/api.php` and `bootstrap/app.php`.

How it works: `auth:sanctum` checks the bearer token before the route executes.

Example: The students, courses, and enrollments routes are all wrapped in `Route::middleware('auth:sanctum')`.

## Postman Collection Usage

What it is: A saved set of API requests you can import into Postman.

Why we used it: It makes manual testing fast and repeatable.

Where it lives: `postman/StudentManagementSystem.postman_collection.json`.

How it works: Import the collection, set the `base_url`, login once, and reuse the bearer token for protected requests.

Example: After login, copy the returned token into Postman’s Authorization tab and call `GET /api/students`.

## Testing Setup

What it is: Automated checks that verify the API still behaves correctly.

Why we used it: It protects the login flow, student CRUD, and access control from regressions.

Where it lives: `tests/Feature/` and `tests/Pest.php`.

How it works: The tests spin up an isolated database, seed or create test records, and send JSON requests to the API.

Example: `StudentApiTest` confirms that authenticated users can create a student and unauthenticated users receive `401`.

## Database Connection Chain

What it is: The flow from `.env` to MySQL.

Why we used it: So you know exactly how Laravel reaches phpMyAdmin’s database.

Where it lives: `.env`, `config/database.php`, migrations, models, phpMyAdmin.

How it works: `.env` stores the database credentials, `config/database.php` reads them, migrations create the tables, Eloquent reads and writes records, and phpMyAdmin lets you visually inspect the same database.

Example: When `.env` says `DB_DATABASE=student_management_system`, Laravel runs migrations against that database and phpMyAdmin shows the resulting tables.