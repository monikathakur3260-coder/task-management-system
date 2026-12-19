
@extends('layouts.app')

@section('content')

<div class="card shadow-sm">
    <div class="card-header">
        <h4 class="mb-0">Edit Task</h4>
    </div>

    <div class="card-body">
        <form action="{{ route('tasks.update', $task) }}" method="POST">
            @csrf
            @method('PUT')

            @include('tasks._form', [
                'buttonText' => 'Update Task'
            ])
        </form>
    </div>
</div>

@endsection

