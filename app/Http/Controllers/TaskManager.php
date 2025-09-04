<?php

namespace App\Http\Controllers;

use App\Models\Tasks;
use Illuminate\Http\Request;

class TaskManager extends Controller
{
    function listTask() {
        $tasks = Tasks::where("status", NULL)->get();
        return view("welcome", compact('tasks'));
    }

    function addTask() {
        return view('tasks.add');
    }

    function addTaskPost(Request $request) {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'deadline' => 'required'
        ]);

        $task = new Tasks();
        $task->title = $request->title;
        $task->description = $request->description;
        $task->deadline = $request->deadline;

        if ($task->save()) {
           return redirect(route('home'))
           ->with('success', 'Task addedd succesfully');
        }
        return redirect(route('task.add'))
        ->with('error', 'An error occurred');
    }

    function updateTaskStatus($id) {
        $task = Tasks::find($id);

        if($task){
            $task->status = $task->status=== 'completed' ? null : 'completed';
            $task->save();
            return redirect(route('home'))
            ->with("success", "Task completed");
        };
        return redirect(route('home'))
        ->with("error", "Error occurred while updating, try again :)");
    }

     function deleteTask($id) {
        if(Tasks::where('id', $id)->delete()){
            return redirect(route('home'))
            ->with("success", "Task deleted");
        };
        return redirect(route('home'))
        ->with("error", "Error occurred while deleting, try again :)");
    }
}
