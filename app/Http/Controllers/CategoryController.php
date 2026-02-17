<?php
namespace App\Http\Controllers;
use App\Models\Categorie;
// Pour valider les données du formulaire avant de créer ou mettre à jour une catégorie
use App\Http\Requests\CategorieRequest;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Categorie::all();// Récupère toutes les catégories de la base de données
        return view('admin.categories.index', compact('categories'));// Retourne la vue admin/categories/index.blade.php avec les données des catégories
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.categories.create');
    }
    /**
     * Store a newly created resource in storage.
     */

    // Enregistre une nouvelle catégorie dans la base de données.
    public function store(CategorieRequest $request)
    {
        Categorie::create($request->validated());
        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully');
    }
   
    public function edit(Categorie $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(CategorieRequest $request, Categorie $category)
    {
       $category->update($request->validated());
        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $category)
    {
       $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully');
    }
}
