# Task Management System

## 1. Project Overview

The Task Management System is a Laravel-based web application that allows authenticated users to create, view, update, and delete tasks.

The application follows Laravel's MVC architecture and uses a Service Layer and Repository Pattern to separate business logic from database operations.

## 2. Technologies Used

- PHP
- Laravel
- MySQL
- HTML and CSS
- JavaScript
- Bootstrap
- PHPUnit / Pest testing

## 3. Project Architecture

The application follows the Model-View-Controller (MVC) architecture.

- **Model:** Handles database interaction.
- **View:** Displays application pages.
- **Controller:** Handles incoming HTTP requests.
- **Service:** Contains application business logic.
- **Repository:** Handles database operations.

### Request Flow

Route → Middleware → Controller → Service → Repository → Model → Database

## 4. Important Directory Structure

- `app/Models` – Eloquent models.
- `app/Http/Controllers` – Application controllers.
- `app/Http/Requests` – Form validation classes.
- `app/Services` – Business logic.
- `app/Repositories` – Repository implementations and interfaces.
- `database/migrations` – Database table definitions.
- `database/factories` – Model factories for testing.
- `resources/views` – Blade templates.
- `routes/web.php` – Web application routes.
- `routes/settings.php` – Settings routes.
- `tests/Feature` – Feature tests.
- `tests/Unit` – Unit tests.

## 5. Repository Pattern

The Repository Pattern separates database operations from business logic.

Example: `TaskRepositoryInterface`

It defines methods such as:
- getAll()
- findById()
- create()
- update()
- delete()

The `TaskRepository` class implements these methods using Laravel Eloquent.

## 6. Service Layer

The `TaskService` class handles task-related operations and communicates with the repository.

This keeps controllers clean and improves code organization and maintainability.

## 7. Dependency Injection

Laravel's service container injects `TaskRepositoryInterface` into `TaskService`.

The interface-to-implementation binding is configured in `AppServiceProvider`.

## 8. Database and Environment Configuration

Database settings are maintained in the `.env` file.

Important environment variables include:

- `DB_CONNECTION`
- `DB_HOST`
- `DB_PORT`
- `DB_DATABASE`
- `DB_USERNAME`
- `DB_PASSWORD`

Sensitive environment values must never be committed to GitHub.

## 9. Authentication and Authorization

The application includes:

- User registration
- Login and logout
- Password reset
- Email verification
- Two-factor authentication support
- Password confirmation

Authentication middleware protects dashboard, task, and settings routes.

## 10. Routing and Middleware

Resource routes are used for task CRUD operations.

The `auth` middleware ensures that only authenticated users can access protected task routes.

Email verification and password confirmation middleware protect relevant account features.

## 11. Form Validation

The application uses Laravel Form Request classes:

- `StoreTaskRequest`
- `UpdateTaskRequest`

These validate task titles, descriptions, statuses, priorities, and due dates.

## 12. Testing

Feature tests verify task CRUD operations and authentication functionality.

The complete test suite currently passes:

- 43 tests passed
- 162 assertions passed
- 0 failed tests

Run the tests using:

```bash
php artisan test
```

## 13. Conclusion

The project demonstrates Laravel application architecture, database operations, dependency injection, repository and service patterns, authentication, validation, middleware, and automated testing.