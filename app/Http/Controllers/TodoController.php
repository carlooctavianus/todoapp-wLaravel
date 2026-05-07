<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Todo;

class TodoController extends Controller 
{
    public function index() 
    {
        $todos = Todo::all(); 
        return view('index', compact('todos'));
    }

    public function store(Request $request) 
    {
        Todo::create([
            'title' => $request->title,
            'status' => 'not_started',
            'due_date' => $request->due_date
        ]); 
        return back();
    }

    public function update(Request $request, $id) 
    {
        $todo = Todo::find($id);
        $todo->update([
            'status' => $request->status
        ]); 
        return back();
    }

    public function destroy($id) 
    {
        $todo = Todo::find($id);
        $todo->delete();
        return back();
    }
} // <--- Tanda kurung penutup class