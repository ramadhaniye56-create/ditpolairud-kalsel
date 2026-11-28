@extends('admin.layout')
@section('title','Galeri Media')
@section('content')
<div class="panel"><form class="form-grid" method="POST" action="{{ route('media.store') }}" enctype="multipart/form-data">@csrf<label>Judul<input name="title" required></label><label>Jenis<select name="type"><option value="photo">Foto</option><option value="video">Video</option><option value="drone">Drone</option><option value="document">Dokumen</option></select></label><label class="full">File<input type="file" name="file" required></label><label class="full">Keterangan<textarea name="caption"></textarea></label><div class="full"><button class="btn gold">Unggah Media</button></div></form></div>
<div class="panel" style="margin-top:16px"><table class="table"><thead><tr><th>Judul</th><th>Jenis</th><th>Tanggal</th><th>Aksi</th></tr></thead><tbody>@foreach($media as $item)<tr><td>{{ $item->title }}</td><td>{{ $item->type }}</td><td>{{ $item->created_at->format('d M Y') }}</td><td><form method="POST" action="{{ route('media.destroy',$item) }}">@csrf @method('DELETE')<button class="btn">Hapus</button></form></td></tr>@endforeach</tbody></table>{{ $media->links() }}</div>
@endsection
