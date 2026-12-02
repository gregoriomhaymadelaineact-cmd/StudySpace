@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-5 fw-bold">Welcome to StudySpace</h1>
    <p class="lead text-muted">Organize your academic tasks, track deadlines, and stay focused with the built-in study timer.</p>
    <div class="d-flex justify-content-center gap-3 mt-4">
        <a href="{{ route('tasks.index') }}" class="btn btn-primary btn-lg">To-Do List ({{ $pendingCount }})</a>
        <a href="{{ route('timer') }}" class="btn btn-outline-primary btn-lg">Study Timer</a>
        <a href="{{ route('history') }}" class="btn btn-outline-secondary btn-lg">Task History ({{ $completedCount }})</a>
    </div>
</div>
@endsection