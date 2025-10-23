<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskStatusRequest;
use Illuminate\Http\Request;
use App\Models\Task;

class UpdateStatusController extends Controller
{
    public function updateStatus(TaskStatusRequest $request, $taskId)
    {
        $status = $request->validated();
        $task = Task::find($taskId);

        if (!$task) {
            return response()->json([
                'message' => 'Task not found'
            ], 404);
        }

        if ($task->assignee_id !== auth()->id()) {
            return response()->json([
                'message' => 'You are not allowed'
            ], 403);
        }

        $task->status = $status['status'];
        $task->save();

        return response()->json([
            'message' => 'Status updated successfully',
            'task' => $task
        ], 200);
    }
}
