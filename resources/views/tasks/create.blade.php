
@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h4 class="mb-0">Create New Task</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf

            @include('tasks._form', [
                'buttonText' => 'Create Task'
            ])
        </form>
    </div>
</div>

@endsection
