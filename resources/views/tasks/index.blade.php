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
        <tr>
            <td>1</td>
            <td>Develop Login System</td>
            <td><span class="badge badge-pill badge-light border text-dark" style="background-color: #e3f2fd;">Web Development</span></td>
            <td>John Doe</td>
            <td><span class="badge badge-success text-white">Active</span></td>
            <td>
                <a href="#" class="btn btn-warning btn-sm">Edit</a>
                <button class="btn btn-danger btn-sm">Delete</button>
            </td>
        </tr>
    </tbody>
</table>
@endsection
      