<?php

namespace App\Http\Controllers\Api;

use App\Models\Tag;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class TagController extends Controller
{

    public function index()
    {
        $tags = Tag::all();
        return response()->json(['data' => $tags], 200);
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|unique:tags|max:255',
        ]);

        $tag = Tag::create($validated);

        return response()->json([
            'message' => 'Etiqueta creada exitosamente',
            'data' => $tag
        ], 201);
    }

    public function show(Tag $tag)
    {
        return response()->json(['data' => $tag], 200);
    }

    public function update(Request $request, Tag $tag)
    {
        $validated = $request->validate([
            'name' => 'required|max:255|unique:tags,name,' . $tag->id,
        ]);

        $tag->update($validated);

        return response()->json([
            'message' => 'Etiqueta actualizada correctamente',
            'data' => $tag
        ], 200);
    }

    public function destroy(Tag $tag)
    {
       $tag->delete();

        return response()->json([
            'message' => 'Etiqueta eliminada exitosamente'
        ], 200);
    }
}
