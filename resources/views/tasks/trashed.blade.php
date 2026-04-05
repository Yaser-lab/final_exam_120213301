@extends('tasks.parent')
@section('content')
<div class="card shadow-sm border-danger">
    <div class="card-header bg-danger text-white"><h3>سلة المحذوفات (الأرشيف)</h3></div>
    <div class="card-body p-0">
        <table class="table">
            <thead>
                <tr>
                    <th>العنوان</th>
                    <th>تاريخ الحذف</th>
                    <th>العمليات</th>
                </tr>
            </thead>
            <tbody>
                @forelse($tasks as $task)
                <tr>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->deleted_at->diffForHumans() }}</td>
                    <td>
                        <a href="{{ route('tasks.restore', $task->id) }}" class="btn btn-success btn-sm">استعادة</a>
                        
                        <form action="{{ route('tasks.forceDelete', $task->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-dark btn-sm">حذف نهائي</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="3" class="text-center">لا توجد مهام محذوفة حالياً</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection