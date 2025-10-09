<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class TaskController extends Controller
{

    public function index()
    {
        $tasks = Task::with('category', 'tags')->get();
        return view('tasks.index', compact('tasks'));
    }


    public function create()
    {
        $categories = Category::all();
        $tags = Tag::all();
        return view('tasks.create', compact('categories', 'tags'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
        ]);

        $task = Task::create($request->only(['title', 'description', 'is_done', 'category_id']));
        $task->tags()->attach($request->tags);

        return redirect()->route('tasks.index')->with('success', 'Tarea creada correctamente');
    }

    public function edit(Task $task)
    {
        $categories = Category::all();
        $tags = Tag::all();
        $task->load(['category', 'tags']);
        return view('tasks.edit', compact('task', 'categories', 'tags'));
    }

    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'tags' => 'nullable|array',
            'tags.*' => 'exists:tags,id',
            'is_done' => 'nullable|in:0,1',
        ]);
        
        if ($request->title) {$task->title = $validated['title'];}
        if ($request->description) {$task->description = $validated['description'] ?? null;}
        $task->is_done = $validated['is_done'] ?? $task->is_done;

        if ($request->category_id) {
            $task->category_id = $validated['category_id'] ?? null;
        }

        $task->save();

        if ($request->has('tags')) {
            $task->tags()->sync($validated['tags'] ?? []);
        }
        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully');
        
       
    }

    public function destroy(Task $task)
    {
        $task->delete();
        return redirect()->route('tasks.index')->with('success', 'Tarea eliminada');
    }
}
