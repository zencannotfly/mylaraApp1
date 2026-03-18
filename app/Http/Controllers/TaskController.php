<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Task;

class TaskController extends Controller
{
   public function index() 
   {
        $tasks = Task::all();
        return view('tasks.index', compact('tasks'));
   }

   public function create()
    {
        return view('tasks.create');
    }

    public function store(Request $request)
    {
        
        $validatedData = $request->validate([
            'date' => 'required',
            'title' => ['required','max:255','unique;tasks,title'],
            'description' => 'required',
        ]);

        Task::create($validatedData);
        return redirect()->route('tasks.index');
        
    }
}

    