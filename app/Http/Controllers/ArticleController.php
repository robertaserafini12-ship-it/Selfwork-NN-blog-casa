<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::with('tags')->latest()->get();

        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        $tags = Tag::orderBy('name')->get();

        return view('articles.create', compact('tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('articles', 'public');
        }

        $article = Article::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'body' => $validated['body'],
            'image' => $imagePath,
        ]);

        $article->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Articolo pubblicato correttamente!');
    }

    public function show(Article $article)
    {
        $article->load('tags');

        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $tags = Tag::orderBy('name')->get();
        $article->load('tags');

        return view('articles.edit', compact('article', 'tags'));
    }

    public function update(Request $request, Article $article)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
        ]);

        $data = [
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'body' => $validated['body'],
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('articles', 'public');
        }

        $article->update($data);
        $article->tags()->sync($validated['tags'] ?? []);

        return redirect()
            ->route('articles.index')
            ->with('success', 'Articolo aggiornato correttamente!');
    }

    public function destroy(Article $article)
    {
        $article->tags()->detach();
        $article->delete();

        return redirect()
            ->route('articles.index')
            ->with('success', 'Articolo eliminato correttamente!');
    }
}