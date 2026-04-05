@extends('tasks.parent')
@section('content')
<div class="card shadow">
    <div class="card-header bg-dark text-white"><h5><i class="fas fa-trash"></i> Trash / Archive</h5></div>
    <div class="card-body">
        <table class="table">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Deleted At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->deleted_at->diffForHumans() }}</td>
                    <td>
                        <button onclick="performRestore({{ $task->id }}, this)" class="btn btn-success btn-sm">Restore</button>
                        <button onclick="performForceDelete({{ $task->id }}, this)" class="btn btn-danger btn-sm">Force Delete</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('script')
<script>
    function performRestore(id, reference) {
    axios.get('/tasks/' + id + '/restore')
    .then(function (response) {
        toastr.success(response.data.text);
        reference.closest('tr').remove(); // حذف السطر من جدول الأرشيف
    });
}

function performForceDelete(id, reference) {
    if(confirm('Are you sure? This action cannot be undone!')) {
        axios.delete('/tasks/' + id + '/force')
        .then(function (response) {
            toastr.success(response.data.text);
            reference.closest('tr').remove();
        });
    }
}
</script>
@endsection