<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('user')->latest()->paginate(10);
        return view('news.index', compact('news'));
    }

    public function create()
    {
        return view('news.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        $request->user()->news()->create($data);

        return redirect()->route('news.index');
    }

    public function show(News $news)
    {
        $news->load('user', 'comments.user');
        return view('news.show', compact('news'));
    }

    public function edit(News $news)
    {
        abort_unless($news->user_id === auth()->id(), 403);
        return view('news.edit', compact('news'));
    }

    public function update(Request $request, News $news)
    {
        abort_unless($news->user_id === auth()->id(), 403);

        $data = $request->validate([
            'title' => 'required|max:255',
            'body' => 'required',
        ]);

        $news->update($data);

        return redirect()->route('news.show', $news);
    }

    public function destroy(News $news)
    {
        abort_unless($news->user_id === auth()->id(), 403);
        $news->delete();

        return redirect()->route('news.index');
    }
}