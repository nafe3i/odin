<?php

namespace App\Http\Controllers;

use App\Models\Categorie;
use Illuminate\Http\Request;
use App\Models\link;

class LinkController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Categorie $categorie = null)
    {
        $query = Link::where('user_id', auth()->id());

        if ($categorie) {
            $query->where('categories_id', $categorie->id);
        }

        $links = $query->get();
        // dd($links);
        return view('links.index', compact('links'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = auth()->user()->categorie()->get();
        // dd(vars: $categories);
        return view('links.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'titre' => 'required',
            'url' => 'required|url',
            'categories_id' => 'required'
        ]);

        Link::create([
            'titre' => $request->titre,
            'url' => $request->url,
            'categories_id' => $request->categories_id,
            'user_id' => auth()->id()
        ]);

        return redirect()->route('links.index')->with('success', 'Lien créé avec succès !');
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
    public function edit($id)
    {
        $link = Link::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        $categories = auth()->user()->categorie()->get();
        return view('links.edit', compact('link','categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Link $link)
    {
        $request->validate([
            'titre' => 'required',
            'url' => 'required|url',
            'categories_id' => 'required|exists:categories,id'
        ]);
        $link->update($request->all());
        return redirect()->route('links.index')->with('success', 'Lien mis à jour avec succès !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Link $link)
    {
        if($link->user_id === auth()->id() 
            && $link->delete()
        )
        {
            return redirect()->back()->with('success', 'Lien supprimé avec succès !');
        }
    }
}
