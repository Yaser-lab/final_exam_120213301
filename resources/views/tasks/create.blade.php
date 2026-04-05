@extends('tasks.parent')
@section('content')
<div class="container-fluid mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-plus-circle mr-2"></i> Create New Task</h5>
                </div>
                <div class="card-body p-4">
                    <form id="create-form">
                        @csrf

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Task Title</label>
                            <input type="text" id="title" class="form-control" placeholder="Enter task title">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-dark">Category Name</label>
                                <select id="category_id" class="form-control">
                                    <option value="" disabled selected>-- Select Category --</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-4">
                                <label class="font-weight-bold text-dark">Task Owner</label>
                                <select id="user_id" class="form-control">
                                    <option value="" disabled selected>-- Select Owner --</option>
                                    @foreach($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Description</label>
                            <textarea id="description" class="form-control" rows="4" placeholder="Briefly describe the task..."></textarea>
                        </div>

                        <div class="form-group mb-4">
                            <label class="font-weight-bold text-dark">Status</label>
                            <select id="status" class="form-control">
                                <option value="pending">Pending</option>
                                <option value="completed">Completed</option>
                            </select>
                        </div>

                        <hr>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('tasks.index') }}" class="btn btn-secondary mr-2">Cancel</a>
                            <button type="button" onclick="performStore()" class="btn btn-primary px-5">Save Task</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
function performStore() {

    let data = {
        title: document.getElementById('title').value,
        category_id: document.getElementById('category_id').value,
        user_id: document.getElementById('user_id').value,
        description: document.getElementById('description').value,
        status: document.getElementById('status').value,
    };

    store("{{ route('tasks.store') }}", data);
}
</script>
@endsection