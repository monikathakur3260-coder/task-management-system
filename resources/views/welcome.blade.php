@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h1>Welcome to Task Management System</h1>

    <p>Please log in to manage your tasks.</p>

    <a href="{{ route('login') }}" class="btn btn-primary">
        Login
    </a>
</div>
@endsection