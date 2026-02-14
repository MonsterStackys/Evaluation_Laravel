<?php

namespace App\Http\Controllers;

// Importations indispensables pour corriger les erreurs "Class not found"
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    
    public function publicIndex()
    {
        // Récupère uniquement les articles dont is_published est à true
        $articles = Article::where('is_published', true)
                           ->latest()
                           ->get();

        return view('blog.index', compact('articles'));
    }

    
     
    public function show($id)
    {
        // failOrFail renvoie une 404 si l'ID n'existe pas
        $article = Article::with('category')->findOrFail($id);
        return view('blog.show', compact('article'));
    }

    
    public function index()
    {
        // Eager loading de la catégorie pour optimiser les performances
        $articles = Article::with('category')->get();
        return view('articles.index', compact('articles'));
    }

    
    public function create()
    {
        // Récupère toutes les catégories pour le menu déroulant
        $categories = Category::all(); 
        return view('articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        // Validation des données saisies (Étape 7)
        $data = $request->validate([
            'title'       => 'required|max:255',
            'content'     => 'required',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Système de brouillon : vérifie si la checkbox est cochée
        $data['is_published'] = $request->has('is_published');

        Article::create($data);

        return redirect()->route('articles.index')->with('success', 'Article créé avec succès !');
    }

    
    public function destroy(Article $article)
    {
        $article->delete();
        return redirect()->back()->with('success', 'Article supprimé.');
    }
}