# Task Management System

A web-based Task Management System developed using Laravel. This project demonstrates Laravel application architecture, MVC principles, Repository Pattern, Service Layer, Dependency Injection, authentication, validation, database operations, and automated testing.

**GitHub Repository:**  
https://github.com/monikathakur3260-coder/task-management-system

---

## 1. Project Overview

The Task Management System is designed to allow authenticated users to manage tasks through a structured web application.

The application provides functionality to:

- Create new tasks.
- View all available tasks.
- View individual task details.
- Update existing tasks.
- Delete tasks.
- Assign task status and priority.
- Set task due dates.
- Validate user input.
- Protect task routes using authentication middleware.

The main objective of this project is to establish a maintainable Laravel application architecture following Laravel conventions and software development best practices.

## 2. Technology Stack

| Technology | Purpose |
|---|---|
| PHP 8.4 | Backend programming language |
| Laravel 13 | PHP application framework |
| MySQL | Relational database |
| HTML5 | Web page structure |
| CSS3 | Styling |
| Bootstrap 5 | Responsive user interface |
| JavaScript | Frontend interactions |
| Blade | Laravel templating engine |
| Composer | PHP dependency management |
| Git and GitHub | Version control |

## 3. Laravel Project Architecture

The application follows the Model-View-Controller (MVC) architecture.

MVC separates the application into three main components.

### Model

Models handle database interactions and represent application data.

Example:

`app/Models/Task.php`

The Task model represents the tasks table and defines the mass-assignable attributes.

```php
class Task extends Model
{
    protected $fillable = [
        'title',
        'description',
        'status',
        'priority',
        'due_date',
    ];
}
```

### View

Views handle the presentation layer and display information to users.

The application uses Laravel Blade templates.

Location:

`resources/views/tasks/`

Examples:

- index.blade.php
- create.blade.php
- edit.blade.php
- show.blade.php
- _form.blade.php

### Controller

Controllers handle incoming requests and coordinate application operations.

Example:

`app/Http/Controllers/TaskController.php`

The TaskController receives requests, calls the TaskService, and returns the appropriate views or redirects.

This keeps controllers focused on handling HTTP requests instead of containing database operations and business logic.

## 4. Project Directory Structure

Important directories and files used in the application:

```text
task-management-system/
│
├── app/
│   ├── Enums/
│   ├── DTOs/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── TaskController.php
│   │   ├── Middleware/
│   │   └── Requests/
│   │       ├── StoreTaskRequest.php
│   │       └── UpdateTaskRequest.php
│   │
│   ├── Models/
│   │   └── Task.php
│   │
│   ├── Providers/
│   │   └── AppServiceProvider.php
│   │
│   ├── Repositories/
│   │   ├── TaskRepository.php
│   │   └── TaskRepositoryInterface.php
│   │
│   └── Services/
│       └── TaskService.php
│
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   ├── factories/
│   └── seeders/
│
├── public/
├── resources/
│   └── views/
│       ├── layouts/
│       ├── tasks/
│       │   ├── _form.blade.php
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   ├── index.blade.php
│       │   └── show.blade.php
│       ├── dashboard.blade.php
│       └── welcome.blade.php
│
├── routes/
│   ├── web.php
│   └── settings.php
│
├── tests/
│   ├── Feature/
│   │   └── TaskCrudTest.php
│   └── Unit/
│
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── package.json
├── phpunit.xml
└── README.md
```

### Purpose of important directories

- **app/Models:** Contains Eloquent models.
- **app/Http/Controllers:** Handles incoming HTTP requests.
- **app/Http/Requests:** Contains request validation classes.
- **app/Repositories:** Separates database operations from business logic.
- **app/Services:** Contains application service logic.
- **app/Providers:** Registers application services and dependencies.
- **database/migrations:** Manages database structure.
- **resources/views:** Contains Blade templates.
- **routes:** Defines application routes.
- **tests:** Contains automated tests.
- **config:** Stores application configuration files.
- **storage:** Stores logs, cache, and generated application files.

The Enums and DTOs directories are reserved for future application development.

## 5. Design Patterns and Development Approach

The project follows several software design principles and patterns.

### 5.1 MVC Pattern

MVC separates the application into Models, Views, and Controllers.

Benefits:

- Separation of responsibilities.
- Easier maintenance.
- Better code organization.
- Improved application scalability.

### 5.2 Repository Pattern

The Repository Pattern separates database access logic from the service and controller layers.

Two files are used:

- TaskRepositoryInterface.php
- TaskRepository.php

The interface defines the operations that the repository must implement.

Example:

```php
interface TaskRepositoryInterface
{
    public function getAll(): Collection;

    public function findById(int $id): Task;

    public function create(array $data): Task;

    public function update(int $id, array $data): Task;

    public function delete(int $id): bool;
}
```

The TaskRepository implements these methods using Laravel Eloquent.

Benefits:

- Separates data access logic.
- Improves maintainability.
- Makes implementation changes easier.
- Supports testing and dependency substitution.

### 5.3 Service Layer Pattern

The Service Layer contains application operations and coordinates repository calls.

Example:

`app/Services/TaskService.php`

```php
class TaskService
{
    protected TaskRepositoryInterface $taskRepository;

    public function __construct(
        TaskRepositoryInterface $taskRepository
    ) {
        $this->taskRepository = $taskRepository;
    }

    public function getAllTasks(): Collection
    {
        return $this->taskRepository->getAll();
    }

    public function createTask(array $data): Task
    {
        return $this->taskRepository->create($data);
    }
}
```

Benefits:

- Keeps controllers lightweight.
- Centralizes application operations.
- Encourages reusable code.
- Separates business operations from database implementation.

### 5.4 Dependency Injection

Dependency Injection is used to provide required objects to classes rather than creating dependencies manually.

The TaskRepositoryInterface is bound to TaskRepository in:

`app/Providers/AppServiceProvider.php`

```php
public function register(): void
{
    $this->app->bind(
        TaskRepositoryInterface::class,
        TaskRepository::class
    );
}
```

Laravel's service container resolves the interface dependency when TaskService is constructed.

Benefits:

- Loose coupling.
- Easier testing.
- Better maintainability.
- Flexible implementation changes.

## 6. Application Request Flow

The application follows this request flow:

```text
User
  |
  v
Web Routes
  |
  v
Authentication Middleware
  |
  v
TaskController
  |
  v
TaskService
  |
  v
TaskRepositoryInterface
  |
  v
TaskRepository
  |
  v
Task Model
  |
  v
MySQL Database
```

The response is returned to the controller and displayed through the appropriate Blade view.

This layered structure separates request handling, application operations, database access, and presentation.

## 7. Database Design and Configuration

The application uses MySQL as its development database.

The tasks table stores the following information:

| Column | Description |
|---|---|
| id | Unique task identifier |
| title | Task title |
| description | Task description |
| status | Current task status |
| priority | Task priority |
| due_date | Task deadline |
| created_at | Record creation timestamp |
| updated_at | Record update timestamp |

### Task status values

- pending
- in_progress
- completed

### Task priority values

- low
- medium
- high

### Environment Configuration

Database credentials and environment-specific settings are maintained in the `.env` file.

Example configuration:

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://task-management-system.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_user
DB_PASSWORD=your_database_password
```

The actual database name, username, and password must be configured according to the developer's local environment.

**Security practices:**

- The `.env` file is excluded from Git using `.gitignore`.
- Database credentials are not committed to GitHub.
- `.env.example` provides a template for environment configuration.
- Application secrets must be kept private.

### Database Migrations

Laravel migrations are used to create and manage the database structure.

Command:

```bash
php artisan migrate
```

Migrations help maintain consistent database structures across development environments.

## 8. Authentication and Authorization

The application uses Laravel authentication functionality.

Authentication ensures that users must log in before accessing protected task management routes.

The task resource routes are protected using authentication middleware.

Example:

```php
Route::resource('tasks', TaskController::class)
    ->middleware('auth');
```

The application also includes authentication-related functionality such as login, registration, logout, and account settings.

Authentication verifies the user's identity. Per-user task ownership and task-specific authorization policies are planned as future enhancements and are not yet implemented.

## 9. Routing and Middleware

Application routes are defined in:

`routes/web.php`

Laravel resource routing is used to define CRUD routes.

Example:

```php
Route::resource('tasks', TaskController::class)
    ->middleware('auth');
```

This generates routes for:

| HTTP Method | Route | Purpose |
|---|---|---|
| GET | /tasks | List tasks |
| GET | /tasks/create | Display task creation form |
| POST | /tasks | Store a new task |
| GET | /tasks/{task} | Display task details |
| GET | /tasks/{task}/edit | Display edit form |
| PUT/PATCH | /tasks/{task} | Update a task |
| DELETE | /tasks/{task} | Delete a task |

Middleware is used to filter incoming requests before they reach the controller.

The authentication middleware protects task management routes from unauthenticated access.

The application also loads the settings routes through `routes/settings.php`.

## 10. Form Request Validation

Dedicated Form Request classes are used to validate incoming task data.

Files:

- StoreTaskRequest.php
- UpdateTaskRequest.php

Example validation rules:

```php
public function rules(): array
{
    return [
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'status' => 'required|in:pending,in_progress,completed',
        'priority' => 'required|in:low,medium,high',
        'due_date' => 'nullable|date',
    ];
}
```

Benefits:

- Keeps validation separate from controllers.
- Prevents invalid data from being stored.
- Makes validation reusable and maintainable.
- Provides clear validation error messages.

## 11. Task CRUD Functionality

The application implements the four basic CRUD operations.

**Create:** Users can create tasks by entering a title, description, status, priority, and due date.

**Read:** Users can view the task list and individual task details.

**Update:** Users can modify existing task information.

**Delete:** Users can remove tasks from the application.

The TaskService and TaskRepository handle the application and database operations respectively.

## 12. Installation and Setup Instructions

Follow these steps to install and run the application locally.

### Prerequisites

Install the following:

- PHP 8.4 or a compatible Laravel-supported version.
- Composer.
- MySQL.
- Node.js and npm.
- Git.

### Step 1: Clone the repository

```bash
git clone https://github.com/monikathakur3260-coder/task-management-system.git
```

### Step 2: Navigate to the project

```bash
cd task-management-system
```

### Step 3: Install PHP dependencies

```bash
composer install
```

### Step 4: Configure environment variables

For Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

### Step 5: Generate application key

```bash
php artisan key:generate
```

### Step 6: Create a MySQL database

Create a database in MySQL and configure its name and credentials in the `.env` file.

### Step 7: Run database migrations

```bash
php artisan migrate
```

### Step 8: Install frontend dependencies

```bash
npm install
```

### Step 9: Build frontend assets

```bash
npm run build
```

### Step 10: Start the Laravel development server

```bash
php artisan serve
```

Open the application in your browser:

```text
http://127.0.0.1:8000
```

## 13. Testing Strategy

Automated testing is used to verify application functionality and reduce errors.

The project includes a TaskCrudTest feature test covering task CRUD operations.

The test suite also includes authentication, email verification, and other application tests.

Run all tests using:

```bash
php artisan test
```

### Test Results

The completed test run produced:

- Total tests passed: 43
- Total assertions: 162
- Failures: 0

The test environment is configured to use SQLite in-memory through `phpunit.xml`, keeping automated tests separate from the development MySQL database.

## 14. Development Strategy

The project was developed in the following stages:

1. Install and configure the Laravel application.
2. Understand the default Laravel directory structure.
3. Configure the development environment and database.
4. Create the Task model and database migration.
5. Design the repository interface and implementation.
6. Implement the service layer.
7. Configure dependency injection through AppServiceProvider.
8. Develop the TaskController.
9. Configure routes and authentication middleware.
10. Implement Form Request validation.
11. Develop Blade views for task operations.
12. Implement task CRUD functionality.
13. Execute automated tests.
14. Document the architecture and upload the project to GitHub.

Git and GitHub are used for version control and project source management.

## 15. Future Enhancements

The following features can be added in future development phases:

- User-specific task ownership and authorization policies.
- Task search and filtering.
- Task pagination.
- Dashboard statistics.
- Task reminders and notifications.
- Task assignment and collaboration.
- API development.
- Improved reporting and analytics.

These enhancements will help make the application more scalable and useful.

## 16. Conclusion

The Task Management System establishes a structured foundation for Laravel application development.

The project demonstrates practical implementation of MVC architecture, Repository Pattern, Service Layer, Dependency Injection, database migrations, authentication, middleware, request validation, CRUD operations, and automated testing.

The architecture promotes separation of responsibilities, maintainability, code organization, and future extensibility.

This project represents the initial application architecture and setup phase and provides a foundation for future feature development.

---

**Developer:** Monika Thakur

**Project:** Task Management System

**Framework:** Laravel 13

**Repository:** https://github.com/monikathakur3260-coder/task-management-system
