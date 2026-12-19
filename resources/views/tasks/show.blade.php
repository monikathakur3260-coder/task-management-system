
@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header bg-dark text-white d-flex justify-content-between">
        <h4 class="mb-0">Task Details</h4>
        <span>Task #{{ $task->id }}</span>
    </div>

    <div class="card-body">

        <h3>{{ $task->title }}</h3>

        <hr>

        <p>
            <strong>Description:</strong><br>
            {{ $task->description ?? 'No description provided.' }}
        </p>

        <p>
            <strong>Status:</strong>
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </p>

        <p>
            <strong>Priority:</strong>
            {{ ucfirst($task->priority) }}
        </p>

        <p>
            <strong>Due Date:</strong>
            {{ $task->due_date ?? 'Not set' }}
        </p>

        <p>
            <strong>Created At:</strong>
            {{ $task->created_at->format('d M Y') }}
        </p>

        <a href="{{ route('tasks.index') }}" class="btn btn-secondary">
            Back to Tasks
        </a>

        <a href="{{ route('tasks.edit', $task) }}" class="btn btn-warning">
            Edit Task
        </a>

    </div>
</div>

@endsection
