<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $totalTareas = Task::count();
        $totalCategorias = Category::count();
        $totalEtiquetas = Tag::count();

        return view('home', compact('totalTareas', 'totalCategorias', 'totalEtiquetas'));
    }
}
