<?php

namespace App\Http\Controllers;

use App\Events\TaskCreated;
use App\Models\Task;
use App\Http\Requests\TaskRequest;
use App\Jobs\SendTaskEmailJob;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tasks = $tasks = Task::with(['category', 'assignee', 'tags'])->paginate(10);

        return response()->json([
            'message' => 'Successful',
            'task' => $tasks,
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(TaskRequest $request)
    {
        $data = $request->validated();
        $task = Task::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'category_id' => $data['category_id'],
            'assignee_id' => $data['assignee_id'],
            'creator_id' => auth()->id(),
            'status' => $data['status'] ?? 'pending'
        ]);

        if(!empty($data['tags_ids'])){
            $task->tags()->attach($data['tags_ids']);
        }

        event(new TaskCreated($task));

        return response()->json([
            'message' => 'Successful',
            'task' => $task->load(['category', 'assignee', 'tags']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $task = Task::findOrFail($id);

        return response()->json([
            'message' => 'Successful',
            'task' => $task->load(['category', 'assignee', 'tags']),
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(TaskRequest $request, string $id)
    {
        $task = Task::findOrFail($id);
        $data = $request->validated();
        $task->update([
            'title' => $data['title'],
            'description' => $data['description'],
            'category_id' => $data['category_id'],
            'assignee_id' => $data['assignee_id'],
            'status' => $data['status'] ?? $task->status
        ]);

        if(!empty($data['tags_ids'])){
            $task->tags()->sync($data['tags_ids']);
        }else{
            $task->tags()->detach();
        }

        return response()->json([
            'message' => 'Successful',
            'task' => $task->load(['category', 'assignee', 'tags']),
        ], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $task = Task::findOrFail($id);
        $task->delete();

        return response()->json([
            'message' => 'Successful'
        ], 204);
    }
}
