<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tags = Tag::where('user_id', auth()->id())->get();
        return view('tags.index', compact('tags'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tags.create');

    }

    /**+
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,NULL,id,user_id,' . auth()->id(),
        ]);

        Tag::create([
            'name' => $request->name,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('tags.index')->with('success', 'Tag created successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Tag $tags)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $tag = Tag::where('id', $id)
            ->where('user_id', auth()->id())
            ->firstOrFail();
        return view('tags.edit', compact('tag'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Tag $tag)
    {
        if ($tag->user_id !== auth()->id()) {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:tags,name,' . $tag->id . ',id,user_id,' . auth()->id()
        ]);

        $tag->update(['name' => $request->name]);

        return redirect()->route('tags.index')->with('success', 'Tag mis à jour !');
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Tag $tags)
    {
        $tags->delete();
        return redirect()->route('tags.index')->with('success', 'Tag supprimé !');
    }
}
