@extends('tasks.parent')
@section('content')
<div class="container-fluid mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-edit mr-2"></i> Edit Task #{{ $task->id }}</h5>
                </div>
                <div class="card-body p-4">
                    <form id="edit_form">
                        @csrf
                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Task Title</label>
                            <input type="text" id="title" class="form-control" value="{{ $task->title }}">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold">Category</label>
                                <select id="category_id" class="form-control">
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ $task->category_id == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold">Task Owner</label>
                                <select id="user_id" class="form-control">
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}" {{ $task->user_id == $user->id ? 'selected' : '' }}>
                                            {{ $user->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12 mb-4">
                                <label class="font-weight-bold">Status</label>
                                <select id="status" class="form-control">
                                    <option value="pending" {{ $task->status == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="completed" {{ $task->status == 'completed' ? 'selected' : '' }}>Completed</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold">Description</label>
                            <textarea id="description" class="form-control" rows="3">{{ $task->description }}</textarea>
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                            <button type="button" onclick="performUpdate({{ $task->id }})" class="btn btn-primary px-5">Update Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
function performUpdate(id) {
    let data = {
        title: document.getElementById('title').value,
        category_id: document.getElementById('category_id').value,
        user_id: document.getElementById('user_id').value,
        status: document.getElementById('status').value,
        description: document.getElementById('description').value,
    };

    // نستخدم الرابط الديناميكي للمسار
    axios.put("/tasks/" + id, data)
        .then(function (response) {
            toastr.success(response.data.text);
            setTimeout(() => {
                window.location.href = "{{ route('tasks.index') }}";
            }, 1000);
        })
        .catch(function (error) {
            // عرض رسالة الخطأ من الـ Validator في الكنترولر
            toastr.error(error.response.data.text);
        });
}
</script>
@endsection
@endsection