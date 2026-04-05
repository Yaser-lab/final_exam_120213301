<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Task;
use App\Models\Category;
use App\Models\User;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    $tasks = Task::with(['category', 'user'])->get();

    return view('tasks.index', compact('tasks'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

    $categories = Category::all();
    $users = User::all();


    return view('tasks.create', compact('categories', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    $validator = Validator::make($request->all(), [
        'title'       => 'required|string|max:255', 
        'category_id' => 'required|exists:categories,id', 
    ]);

    if ($validator->fails()) {
        return response()->json([
            'icon'  => 'error',
            'title' => 'Validation Error',
            'text'  => $validator->errors()->first()
        ], 400);
    }
    $task = new Task();
    $task->title       = $request->title;
    $task->category_id = $request->category_id;
    $task->user_id     = $request->user_id;     
    $task->status      = $request->status;      
    $task->description = $request->description;

    $saved = $task->save();
    return response()->json([
        'icon'  => 'success',
        'title' => 'Success',
        'text'  => 'Task saved successfully!'
    ], 200);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
    $task = Task::findOrFail($id); 
    $categories = Category::all();
    $users = User::all();
    
    return view('tasks.edit', compact('task', 'categories', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        
        $validator = Validator::make($request->all(), [
            'title'       => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'user_id'     => 'required|exists:users,id',
            'status'      => 'required|in:pending,completed',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'icon'  => 'error',
                'title' => 'Validation Error',
                'text'  => $validator->errors()->first()
            ], 400);
        }
        $task = Task::findOrFail($id);
        
        $task->title       = $request->title;
        $task->category_id = $request->category_id;
        $task->user_id     = $request->user_id;
        $task->status      = $request->status;
        $task->description = $request->description;

        $saved = $task->save();

        // 4. إرسال رد النجاح
        if ($saved) {
            return response()->json([
                'icon'  => 'success',
                'title' => 'Updated!',
                'text'  => 'Task updated successfully'
            ], 200);
        } else {
            return response()->json([
                'icon'  => 'error',
                'title' => 'Failed!',
                'text'  => 'Something went wrong while updating'
            ], 500);
        }
    }
    public function trashed()
    {
    $tasks = Task::onlyTrashed()->with(['category', 'user'])->get();
    return view('tasks.trashed', compact('tasks'));
    }
    public function restore($id) {
        $task = Task::withTrashed()->findOrFail($id);
        $task->restore(); 
        return response()->json(['icon' => 'success', 'text' => 'Task restored successfully!'], 200);
    }

    public function forceDelete($id) {
    $task = Task::withTrashed()->findOrFail($id);
    $task->forceDelete(); 
    return response()->json(['icon' => 'success', 'text' => 'Task deleted permanently!'], 200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
    $task = Task::findOrFail($id);
    $task->delete();
    return response()->json(['icon' => 'success', 'text' => 'Task moved to Trash!'], 200);
}
}