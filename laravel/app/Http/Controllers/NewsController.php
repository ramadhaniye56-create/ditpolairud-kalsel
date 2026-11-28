<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        return view('admin.news.index', ['news' => News::latest()->paginate(20)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255', 'excerpt' => 'nullable|max:500', 'content' => 'required',
            'category_id' => 'nullable|exists:categories,id', 'status' => 'required|in:draft,scheduled,published,archived',
            'published_at' => 'nullable|date', 'featured_image' => 'nullable|image|max:4096',
        ]);
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        $data['author_id'] = $request->user()->id;
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('news', 'public');
        }
        $news = News::create($data);

        return redirect()->route('news.index')->with('success', 'Berita berhasil disimpan.');
    }

    public function update(Request $request, News $news)
    {
        $data = $request->validate(['title' => 'required|max:255', 'excerpt' => 'nullable|max:500', 'content' => 'required', 'status' => 'required|in:draft,scheduled,published,archived', 'published_at' => 'nullable|date']);
        $news->update($data);

        return back()->with('success', 'Berita berhasil diperbarui.');
    }

    public function destroy(News $news)
    {
        $news->delete();

        return back()->with('success', 'Berita diarsipkan.');
    }
}
