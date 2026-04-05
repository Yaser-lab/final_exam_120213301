@extends('tasks.parent')
@section('content')
<div class="card shadow-sm col-md-8 mx-auto mt-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-info-circle"></i>  task detailes</h5>
        <a href="{{ route('tasks.index') }}" class="btn btn-secondary btn-sm text-white">Back </a>
    </div>

    <div class="card-body">
        <div class="row mb-4">
            <div class="col-sm-4 fw-bold text-muted">title:</div>
            <div class="col-sm-8 h5 text-primary">{{ $task->title }}</div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-sm-4 fw-bold text-muted">description:</div>
            <div class="col-sm-8 text-dark">
                {{ $task->description ?? 'There no description' }}
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-sm-4 fw-bold text-muted">caategory:</div>
            <div class="col-sm-8">
                <span class="badge p-2" style="background-color: {{ $task->category->color }}; font-size: 0.9rem;">
                    <i class="fas fa-tag"></i> {{ $task->category->name }}
                </span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-sm-4 fw-bold text-muted">status</div>
            <div class="col-sm-8">
                @if($task->status == 'completed')
                    <span class="badge bg-success p-2"><i class="fas fa-check-circle"></i> Completed</span>
                @else
                    <span class="badge bg-warning p-2 text-dark"><i class="fas fa-clock"></i>Pending</span>
                @endif
            </div>
        </div>

        <hr>

        <div class="row mb-4">
            <div class="col-sm-4 fw-bold text-muted">Owner:</div>
            <div class="col-sm-8">
                <i class="fas fa-user-circle text-secondary"></i> {{ $task->user->name }}
            </div>
        </div>

        <div class="row">
            <div class="col-sm-4 fw-bold text-muted">created at:</div>
            <div class="col-sm-8">
                <i class="fas fa-calendar-alt text-secondary"></i> {{ $task->created_at->format('Y-m-d H:i') }}
            </div>
        </div>
    </div>

    <div class="card-footer bg-light d-flex justify-content-end gap-2">
        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-info text-white">
            <i class="fas fa-edit"></i> update
        </a>
        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger" onclick="return confirm('هل تريد حذف هذه المهمة؟')">
                <i class="fas fa-trash"></i> delete
            </button>
        </form>
    </div>
</div>
@endsection