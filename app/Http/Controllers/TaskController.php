<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskCreateRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Models\Task;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{

    public static function index() : Collection
    {
        return Auth::user()->tasks()->orderBy('order')->get() ?? collect();
    }

    public function store(TaskCreateRequest $request): Task
    {
        return Task::create([...$request->all(), 'user_id' => Auth::user()->id]);
    }

    public function update(TaskUpdateRequest $request, Task $task) : Task
    {
        $task->update($request->all());
        return $task;
    }
}
