@extends('tasks.parent')
@section('content')
<table class="table table-bordered table-hover">
    <thead class="thead-dark">
        <tr>
            <th>#</th>
            <th>Task Title</th>
            <th>Category Name</th>
            <th>Task Owner</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tasks as $task)
        <tr>
            <td>{{ $task->id }}</td>
            <td>{{ $task->title }}</td>
            
            <td>
                <span class="badge badge-pill border text-dark" style="background-color: #e3f2fd;">
                    {{ $task->category->name }}
                </span>
            </td>
            
            <td>{{ $task->user->name }}</td>
            
            <td>
                @if($task->status == 'completed')
                    <span class="badge badge-success text-white px-3">Completed</span>
                @else
                    <span class="badge badge-warning text-dark px-3">Pending</span>
                @endif
            </td>
            
            <td>
                <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-warning btn-sm">
                    <i class="fas fa-edit"></i> Edit
                </a>
                
                <button type="button" onclick="performDestroy({{ $task->id }}, this)" class="btn btn-danger btn-sm">
                    <i class="fas fa-trash"></i> Delete
                </button>
            </td>
            <td>
                    <a href="{{ route('tasks.trashed') }}" class="btn btn-secondary shadow-sm">
                    <i class="fas fa-archive"></i> View Archive (Trashed Tasks)
                    </a>
            </td>
        </tr>

        @endforeach
    </tbody>
</table>
@endsection

@section('script')
<script>
function performDestroy(id, reference) {
    axios.delete('/tasks/' + id)
    .then(function (response) {
        toastr.success(response.data.text);
        reference.closest('tr').remove(); 
    });
}
</script>
@endsection
      