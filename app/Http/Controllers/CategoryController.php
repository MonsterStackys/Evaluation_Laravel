<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index() {
        $categories = Category::all();
        return view('categories.index', compact('categories'));
    }

    public function store(Request $request) {
        $request->validate(['name' => 'required|unique:categories|max:255']);
        Category::create($request->all());
        return redirect()->back()->with('success', 'Catégorie créée !');
    }

    public function destroy(Category $category) {
        $category->delete();
        return redirect()->back()->with('success', 'Catégorie supprimée !');
    }
}