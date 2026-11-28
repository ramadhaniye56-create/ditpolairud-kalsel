<?php

namespace App\Http\Controllers;

use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PortfolioController extends Controller
{
    public function index()
    {
        return view('admin.portfolios.index', ['portfolios' => Portfolio::latest()->paginate(20)]);
    }

    public function create()
    {
        return view('admin.portfolios.form', ['portfolio' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|max:100',
            'description' => 'required',
            'location' => 'nullable|max:255',
            'activity_date' => 'nullable|date',
            'status' => 'required|in:draft,published,archived',
            'featured_image' => 'nullable|image|max:4096',
        ]);
        $data['slug'] = Str::slug($data['title']).'-'.Str::lower(Str::random(5));
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('portfolio', 'public');
        }
        Portfolio::create($data);

        return redirect()->route('portfolios.index')->with('success', 'Portofolio berhasil ditambahkan.');
    }

    public function edit(Portfolio $portfolio)
    {
        return view('admin.portfolios.form', ['portfolio' => $portfolio]);
    }

    public function update(Request $request, Portfolio $portfolio)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'category' => 'required|max:100',
            'description' => 'required',
            'location' => 'nullable|max:255',
            'activity_date' => 'nullable|date',
            'status' => 'required|in:draft,published,archived',
            'featured_image' => 'nullable|image|max:4096',
        ]);
        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('portfolio', 'public');
        }
        $portfolio->update($data);

        return redirect()->route('portfolios.index')->with('success', 'Portofolio berhasil diperbarui.');
    }

    public function destroy(Portfolio $portfolio)
    {
        $portfolio->delete();

        return back()->with('success', 'Portofolio dihapus.');
    }
}
