<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index()
    {
        $tasks = Task::query()->with('employee')->get();
        return view('tasks.home', compact('tasks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'employee' => 'required',
            'due_date' => 'required|date',
            'status' => 'required',
        ]);
        Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'employee_id' => $request->employee,
            'due_date' => $request->due_date,
            'status' => $request->status,
        ]);
        return to_route('tasks.index')->with('status', 'Task created successfully');
    }

    public function create()
    {
        $employees = Employee::query()
            ->where('status', 'active')
            ->get();
        $status = collect([
            (object) [
                'name' => 'Pending',
                'value' => 'pending',
            ],
            (object) [
                'name' => 'Done',
                'value' => 'done',
            ]
        ]);
        return view('tasks.create', compact('employees', 'status'));
    }

    public function show(Task $task)
    {
        $task->load('employee');
        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        $employees = Employee::query()->get();
        $status = collect([
            (object) [
                'name' => 'Pending',
                'value' => 'pending',
            ],
            (object) [
                'name' => 'Done',
                'value' => 'done',
            ]
        ]);
        return view('tasks.edit', compact('task', 'employees', 'status'));
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return to_route('tasks.index')->with('status', 'Task deleted successfully');
    }

    public function done(Task $task)
    {
        $task->update([
            'status' => 'done'
        ]);
        return back()->with('status', 'Task mark as done');
    }

    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'employee' => 'required',
            'due_date' => 'required|date',
            'status' => 'required',
        ]);
        $task->update([
            'title' => $request->title,
            'description' => $request->description,
            'employee_id' => $request->employee,
            'due_date' => $request->due_date,
            'status' => $request->status,
        ]);
        return to_route('tasks.index')->with('status', 'Task updated successfully');
    }

    public function pending(Task $task)
    {
        $task->update([
            'status' => 'pending'
        ]);
        return back()->with('status', 'Task mark as pending');
    }
}
