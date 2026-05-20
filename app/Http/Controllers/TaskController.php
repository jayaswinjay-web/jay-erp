<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ScopesCompany;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskRequest;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    use ScopesCompany;

    protected $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index()
    {
        $company = $this->currentCompany();
        
        $tasks = Task::where('company_id', $company->id)->paginate(20);
        return view('projects/tasks.index', compact('tasks'));
    }

    public function create()
    {
        
        return view('projects/tasks.create');
    }

    public function store(StoreTaskRequest $request)
    {
        $company = $this->currentCompany();
        
        $task = $this->taskService->create($company, $request->validated());
        return redirect()->route('tasks.index')->with('success', 'Task created successfully');
    }

    public function show(Task $task)
    {
        
        return view('projects/tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        
        return view('projects/tasks.edit', compact('task'));
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        
        $this->taskService->update($task, $request->validated());
        return redirect()->route('tasks.index')->with('success', 'Task updated successfully');
    }

    public function destroy(Task $task)
    {
        
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully');
    }
}
