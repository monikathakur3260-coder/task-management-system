@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Dashboard</h1>

    <p>Welcome to your Task Management System!</p>

    <a href="{{ route('tasks.index') }}" class="btn btn-primary">
        Manage Tasks
    </a>
</div>
@endsection