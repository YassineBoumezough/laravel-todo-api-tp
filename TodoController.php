<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;

class TodoController extends Controller
{

    public function index()
    {
        $todos = Todo::all();

        return response()->json([
            'data' => $todos,
            'message' => 'Todos retrieved successfully'
        ],200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'=>'required|string|max:255',
            'description'=>'nullable|string',
            'priority'=>'nullable|in:low,medium,high'
        ]);

        $todo = Todo::create($validated);

        return response()->json([
            'data'=>$todo,
            'message'=>'Todo created successfully'
        ],201);
    }

    public function show($id)
    {
        $todo = Todo::find($id);

        if(!$todo){
            return response()->json([
                'message'=>'Todo not found'
            ],404);
        }

        return response()->json([
            'data'=>$todo
        ],200);
    }

    public function update(Request $request, $id)
    {
        $todo = Todo::find($id);

        if(!$todo){
            return response()->json([
                'message'=>'Todo not found'
            ],404);
        }

        $validated = $request->validate([
            'title'=>'sometimes|string|max:255',
            'description'=>'nullable|string',
            'priority'=>'nullable|in:low,medium,high'
        ]);

        $todo->update($validated);

        return response()->json([
            'data'=>$todo,
            'message'=>'Todo updated successfully'
        ],200);
    }

    public function destroy($id)
    {
        $todo = Todo::find($id);

        if(!$todo){
            return response()->json([
                'message'=>'Todo not found'
            ],404);
        }

        $todo->delete();

        return response()->json([
            'message'=>'Todo deleted successfully'
        ],204);
    }

    public function complete($id)
    {
        $todo = Todo::find($id);

        if(!$todo){
            return response()->json([
                'message'=>'Todo not found'
            ],404);
        }

        $todo->update([
            'completed'=>true
        ]);

        return response()->json([
            'data'=>$todo,
            'message'=>'Todo marked as completed'
        ],200);
    }
}
