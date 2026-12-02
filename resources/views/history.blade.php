@extends('layouts.app')

@section('content')
<h2 class="mb-3">Task History (Completed Tasks)</h2>

<div class="card shadow-sm">
    <div class="card-body">
        @if($completedTasks->isEmpty())
            <p class="text-muted text-center my-3">No completed tasks yet.</p>
        @else
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Original Deadline</th>
                        <th>Completed At</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($completedTasks as $task)
                    <tr>
                        <td class="text-decoration-line-through text-muted">{{ $task->title }}</td>
                        <td>{{ $task->description ?? '—' }}</td>
                        <td>{{ \Carbon\Carbon::parse($task->due_date)->format('M d, Y') }}</td>
                        <td>{{ $task->updated_at->format('M d, Y h:i A') }}</td>
                        <td>
                            <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Remove from history?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection