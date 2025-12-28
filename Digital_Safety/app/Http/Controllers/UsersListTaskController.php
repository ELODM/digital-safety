<?php

namespace App\Http\Controllers;

use App\Models\Projet;
use App\Models\Task;
use App\Models\User;
use App\Models\UserListTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UsersListTaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    // public function index(Request $request)
    // {
    //     $list = DB::table('user_list_tasks')
    //         ->join('users', 'user_list_tasks.user_id', '=', 'users.id')
    //         ->join('tasks', 'user_list_tasks.task_id', '=', 'tasks.id')
    //         ->select('user_list_tasks.*', 'users.name as user_name', 'tasks.title as task_title', 'tasks.description as tasks_description');
    //     // dd($list);
    //     if ($request->has('id')) {
    //         $list->where('user_list_tasks.user_id', $request->id);
    //     }
    //     $list = $list->get();

    //     if ($request->wantsJson()) {
    //         return response()->json(['list' => $list]);
    //     }

    //     return view('users_lists.index', compact('list'));
    // }
//     public function index(Request $request)
// {
//     $users = User::with(['assignedTasks' => function ($q) {
//         $q->with('site')->orderBy('due_date');
//     }])->get();

//     $selectedUser = $request->has('user_id')
//         ? User::with('assignedTasks.site')->find($request->user_id)
//         : null;

//     return view('users_lists.index', compact('users', 'selectedUser'));
// }
public function index(Request $request)
{
    $users = User::all();
    $selectedUser = null;
    $tasks = [];

    if ($request->has('user_id')) {
        $selectedUser = User::with(['assignedTasks' => function ($query) {
            $query->select('tasks.id', 'tasks.title', 'tasks.status', 'tasks.due_date')
                ->withPivot('progress');
        }])->find($request->user_id);
    }

    return view('users_lists.index', compact('users', 'selectedUser'));
}


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::all();
        $tasks = Task::all();
        return view('users_lists.create', compact('users', 'tasks'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            // Add validation rules for the input fields
            'task_id' => 'required',
            'user_id' => 'required',
        ]);

        UserListTask::create($validatedData);

        return redirect()->route('users_lists.index')->with('success', 'User List Task added successfully');
    }



    public function destroy($id)
    {
        /* `dd();` is a debugging function in Laravel that stands for "dump and die". It is used to dump a
variable's contents and end the script's execution. In this case, it is being used to debug the
`` variable by printing its contents and stopping the script's execution at that point. */
        // dd($id);

        $task = UserListTask::find($id);

        if ($task) {
            // Task not found, handle the error as needed
            $task->delete();
            return back()->with('success', 'User List Task deleted successfully');
        }
        return back()->with('success', 'User List are NOTE  deleted successfully');
    }
}
