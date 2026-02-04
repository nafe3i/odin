<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // public function __construct()
    // {
    //     $this->middleware('auth' ,'active');
    // }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $category = Categorie::where('user_id', auth()->id())->paginate(3);
        return view('category.index', compact('category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500'
        ]);
        Categorie::create([
            'name' => $request->name,
            'description' => $request->description,
            'user_id' => auth()->id()
        ]);
        return redirect()->route('categorie.index')->with('success', 'Catégorie créée avec succès !');

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Categorie $categorie)
    {
        if ($categorie->user_id !== auth()->id()) {
            abort(403, 'Accès non autorisé');
        }
        return view('category.edit', compact('categorie'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Categorie $categorie)
    {
        if ($categorie->user_id !== auth()->id()) {
            abort(403);
        }
        $request->validate([
            'name' => 'string|required|max:255',
            'description' => 'nullable|string|max:500'
        ]);
        $categorie->update($request->only(['name', 'description']));
        dd($request->all(), $categorie);
        return redirect()->route('categorie.index')->with('success', 'Catégorie modifiée !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Categorie $categorie)
    {
        if ($categorie->user_id !== auth()->id()) {
            abort(403);
        }
        $categorie->delete();
        return redirect()->back()->with('success', 'Catégorie supprimée !');
    }
}
