<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
namespace App\Http\Controllers;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Task;
use App\Models\Projet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index ()
    {
        $tasks=Auth::user()->tasks;
        return response()->json($tasks, 200);
    }

    public function getTasksByPriority ()
    {
        $tasks=Auth::user()->tasks()->orderByRaw("FIELD(priority,'High','Low')")->get();
        return response()->json($tasks, 200);
    }

    public function store(StoreTaskRequest $request)
    {
        $user_id=Auth::user()->id;
        $validatedData=$request->validated();
        $validatedData['user_id']=$user_id;
        $task=Task::create($validatedData);
        return response()->json($task, 201);
    }



    public function show($id)
    {
        $user_id=Auth::user()->id;
        $task=Task::find($id);
        if($task->user_id != $user_id)
            return response()->json(['message'=>'Unauthurized'], 403);
        return response()->json($task, 200);
    }



    public function update(UpdateTaskRequest $request,$id)
    {
        $user_id=Auth::user()->id;
        $task = Task::findOrfail($id);
        if($task->user_id != $user_id)
            return response()->json(['message'=>'Unauthurized'], 403);
        $task->update($request->validated());
        return response()->json($task, 200);
    }



    public function destroy($id)
    {
        $user_id=Auth::user()->id;
        $task=Task::findOrFail($id);
        if($task->user_id != $user_id)
            return response()->json(['message'=>'Unauthurized'], 403);
        $task->delete();
        return response()->json(null, 204);
    }

    public function getTaskUser($id)
    {
        $user = Task::findorfail($id)->user;
        return response()->json($user, 200);
    }

    public function addProjetsToTask(Request $request,$taskId)
    {
        $task=Task::findOrFail($taskId);
        $task->projets()->attach($request->projet_id);
        return response()->json('Projet attached successfully', 200);
    }

    public function getTaskProjets($taskId)
    {
        $projets=Task::findOrFail($taskId)->projets;
        return response()->json($projets, 200);
    }
    public function getAllTasks()
    {
        $tasks=Task::all();
        return response()->json($tasks, 200);
    }
    
}

