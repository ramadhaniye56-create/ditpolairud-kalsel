<?php

namespace App\Http\Controllers;

use App\Models\Media;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function index()
    {
        return view('admin.media.index', ['media' => Media::latest()->paginate(30)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required|max:255', 'type' => 'required|in:photo,video,drone,document', 'caption' => 'nullable', 'portfolio_id' => 'nullable|exists:portfolios,id', 'file' => 'required|file|max:20480']);
        $data['file_path'] = $request->file('file')->store('media', 'public');
        unset($data['file']);
        Media::create($data);

        return back()->with('success', 'Media berhasil diunggah.');
    }

    public function destroy(Media $media)
    {
        $media->delete();

        return back()->with('success', 'Media dihapus.');
    }
}
