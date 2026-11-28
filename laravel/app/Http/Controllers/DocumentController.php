<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function index()
    {
        return view('admin.documents.index', ['documents' => Document::latest()->paginate(30)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title' => 'required|max:255', 'category' => 'required|in:PPID,Laporan,Peraturan,Layanan,Lainnya', 'is_public' => 'nullable|boolean', 'file' => 'required|file|mimes:pdf,doc,docx,xls,xlsx|max:20480']);
        $data['file_path'] = $request->file('file')->store('documents', 'public');
        $data['is_public'] = $request->boolean('is_public');
        unset($data['file']);
        Document::create($data);

        return back()->with('success', 'Dokumen berhasil diunggah.');
    }

    public function destroy(Document $document)
    {
        $document->delete();

        return back()->with('success', 'Dokumen dihapus.');
    }
}
