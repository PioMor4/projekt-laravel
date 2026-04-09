<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PostController extends Controller
{
    // LISTA + SEARCH + FILTER + SORT
    public function index(Request $request)
    {
        $query = Post::query();

        // SEARCH
        if ($request->search) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        // FILTER (CATEGORY + SORT w jednym polu "filter")
        $filter = $request->filter;

        if ($filter) {

            // SORTOWANIE
            if ($filter === 'desc') {
                $query->orderBy('created_at', 'desc');
            } elseif ($filter === 'asc') {
                $query->orderBy('created_at', 'asc');

            // KATEGORIA
            } else {
                $query->where('category', $filter)
                      ->orderBy('created_at', 'desc');
            }

        } else {
            // domyślnie: najnowsze
            $query->orderBy('created_at', 'desc');
        }

        $posts = $query->paginate(6)->withQueryString();

        return view('posts.index', compact('posts'));
    }

    // SHOW POST + COMMENTS + RELATED
    public function show(Post $post)
    {
        $comments = $post->comments()->latest()->get();

        $relatedPosts = Post::where('id', '!=', $post->id)
            ->latest()
            ->take(3)
            ->get();

        return view('posts.show', compact('post', 'comments', 'relatedPosts'));
    }

    // CREATE FORM
    public function create()
    {
        return view('posts.create');
    }

    // STORE POST
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'lead' => 'nullable|string',
            'photo' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        Post::create($validated);

        return redirect()->route('posts.index')
            ->with('success', 'Post został dodany!');
    }

    // EDIT FORM
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    // UPDATE POST
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
            'author' => 'nullable|string|max:255',
            'category' => 'nullable|string|max:255',
            'lead' => 'nullable|string',
            'photo' => 'nullable|string',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        $post->update($validated);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Post zaktualizowany!');
    }

    // DELETE POST
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')
            ->with('success', 'Post usunięty!');
    }
}