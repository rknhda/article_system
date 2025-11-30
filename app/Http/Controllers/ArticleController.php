<?php

namespace App\Http\Controllers;

use App\Models\article;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $article = article::where('user_id', Auth::id())->get()
            ->sortByDesc('created_at');
        return view('pages.article.index', compact('article'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('pages.article.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string',
        ]);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;

        while (article::where('slug', $slug)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }
        article::create([
            'title' => $request->title,
            'image' => $imagePath,
            'description' => $request->description,
            'slug' => $slug,
            'user_id' => Auth::id(),
        ]);
        return redirect()->route('articles.index')->with('success', 'Article created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
        $article = article::findOrFail($id);
        return view('pages.article.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
        $article = article::findOrFail($id);
        return view('pages.article.update', compact('article'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
        $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'required||image|mimes:jpg,jpeg,png|max:2048',
            'description' => 'required|string',
        ]);

        $articles = article::findOrFail($id);

        $slug = Str::slug($request->title);
        $originalSlug = $slug;
        $counter = 1;
        while (article::where('slug', $slug)->where('id', '!=', $articles->id)->exists()) {
            $slug = $originalSlug . '-' . $counter++;
        }

        if ($request->hasFile('image')) {
            if ($articles->image && Storage::disk('public')->exists($articles->image)) {
                Storage::disk('public')->delete($articles->image);
            }
            $imagePath = $request->file('image')->store('articles', 'public');
            $articles->image = $imagePath;
        }

        $articles->title = $request->title;
        $articles->description = $request->description;
        $articles->slug = $slug;
        $articles->save();
        return redirect()->route('articles.index')->with('success', 'Article updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = article::findOrFail($id);
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Article deleted successfully.');
    }
}
