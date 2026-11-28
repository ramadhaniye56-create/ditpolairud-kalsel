@extends('admin.layout')
@section('title','Manajemen Berita')
@section('content')
<div class="panel"><div class="toolbar"><h2 style="margin:0">Daftar Berita</h2></div>
<form class="form-grid" method="POST" action="{{ route('news.store') }}" enctype="multipart/form-data">@csrf
<label class="full">Judul<input name="title" required></label>
<label>Ringkasan<input name="excerpt"></label>
<label>Status<select name="status"><option value="draft">Draft</option><option value="scheduled">Terjadwal</option><option value="published">Dipublikasi</option></select></label>
<label>Publikasi<input type="datetime-local" name="published_at"></label>
<label>Gambar Utama<input type="file" name="featured_image" accept="image/*"></label>
<label class="full">Isi Berita<textarea name="content" required></textarea></label>
<div class="full"><button class="btn gold">Simpan Berita</button></div></form></div>
<div class="panel" style="margin-top:16px"><table class="table"><thead><tr><th>Judul</th><th>Status</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>@foreach($news as $item)<tr><td>{{ $item->title }}</td><td>{{ $item->status }}</td><td>{{ $item->created_at->format('d M Y') }}</td><td><form method="POST" action="{{ route('news.destroy',$item) }}" onsubmit="return confirm('Arsipkan berita?')">@csrf @method('DELETE')<button class="btn">Arsipkan</button></form></td></tr>@endforeach</tbody></table>{{ $news->links() }}</div>
@endsection
