<?php

namespace App\Http\Controllers;

use App\Services\TaskService;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    // Display all tasks
    public function index(): View
    {
        $tasks = $this->taskService->getAllTasks();

        return view('tasks.index', compact('tasks'));
    }

    // Show create task form
    public function create(): View
    {
        return view('tasks.create');
    }

    // Store new task
    public function store(StoreTaskRequest $request): RedirectResponse
    {
        $this->taskService->createTask($request->validated());

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    // Display a task
    public function show(Task $task): View
    {
        $task = $this->taskService->getTaskById($task->id);

        return view('tasks.show', compact('task'));
    }

    // Show edit form
    public function edit(Task $task): View
    {
        $task = $this->taskService->getTaskById($task->id);

        return view('tasks.edit', compact('task'));
    }

    // Update task
    public function update(
        UpdateTaskRequest $request,
        Task $task
    ): RedirectResponse {
        $this->taskService->updateTask(
            $task->id,
            $request->validated()
        );

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    // Delete task
    public function destroy(Task $task): RedirectResponse
    {
        $this->taskService->deleteTask($task->id);

        return redirect()
            ->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
