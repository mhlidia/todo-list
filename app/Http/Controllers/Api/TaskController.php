<?php

namespace App\Http\Controllers\Api;

use App\Models\Task;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TaskController extends Controller
{

    public function index()
    {
        $tasks = Task::with('category', 'tags')->get();
        return response()->json(['data' => $tasks], 200);
    }
 
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'array|nullable',
            'tags.*' => 'exists:tags,id'
        ]);

        $task = Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'status' => $validated['status'] ?? 'pendiente',
            'category_id' => $validated['category_id'] ?? null,
        ]);

        if (!empty($validated['tags'])) {
            $task->tags()->sync($validated['tags']);
        }

        return response()->json([
            'message' => 'Tarea creada exitosamente',
            'data' => $task->load(['category', 'tags'])
        ], 201);
    }

    public function show(Task $task)
    {
        return response()->json([
            'data' => $task->load(['category', 'tags'])
        ], 200);
    }

    public function update(Request $request, Task $task)
    {    
       $validated = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable|string',
            'status' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'array|nullable',
            'tags.*' => 'exists:tags,id'
        ]);

        $task->update($validated);

        if (!empty($validated['tags'])) {
            $task->tags()->sync($validated['tags']);
        }

        return response()->json([
            'message' => 'Tarea actualizada correctamente',
            'data' => $task->load(['category', 'tags'])
        ], 200);
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return response()->json([
            'message' => 'Tarea eliminada exitosamente'
        ], 200);
    }
}
