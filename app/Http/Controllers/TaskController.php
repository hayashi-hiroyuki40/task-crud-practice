<?php

namespace App\Http\Controllers;

use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Nette\Schema\Message;
class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks=Task::all();
        
        return TaskResource::collection($tasks);

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated=$request->validate([
            'title' => 'required|string|max:255',
            'description'=>'nullable|string',
        ]);
        $task=Task::create([
            'user_id' => 1,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => 'pending',
        ]);
        return (new TaskResource($task))
        ->additional([
            'message'=>'タスクを作成しました'
        ])->response()
        ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task=Task::where('user_id',1)->find($id);

    if(!$task){
        return response()->json([
            'message'=>'タスクが見つかりません',
            'error_code'=>'TASK_NOT_FOUND'
        ],404);
    }
        return (new TaskResource($task));
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $task=Task::where('user_id',1)->find($id);

        if(!$task){
            return response()->json([
                'message'=>'タスクが見つかりません',
                'error_code'=>'TASK_NOT_FOUND'
            ],404);
        }
        $validated=$request->validate([
            'title'=>'required|string|max:255',
            'description'=>'nullable|string',
            'status' => 'required|in:pending,in_progress,completed',
        ]);
        $task->update($validated);

        return (new TaskResource($task))
        ->additional(['message'=>'タスクを更新しました'
        ])->response()->setStatusCode(200);
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task=Task::where('user_id',1)->find($id);

        if(!$task){
            return response()->json([
                'message'=>'タスクが見つかりません',
                'error_code'=>'TASK_NOT_FOUND'
            ],404);
        }
        $task->delete();
        
        return response()->json(null, 204);
    }
}
