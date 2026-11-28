@extends('admin.layout')
@section('title','Digital Portofolio')
@section('content')
<div class="panel"><div class="toolbar"><h2 style="margin:0">Daftar Portofolio</h2><a class="btn gold" href="{{ route('portfolios.create') }}">+ Tambah Portofolio</a></div><table class="table"><thead><tr><th>Kegiatan</th><th>Kategori</th><th>Lokasi</th><th>Status</th><th>Aksi</th></tr></thead><tbody>@foreach($portfolios as $item)<tr><td>{{ $item->title }}</td><td>{{ $item->category }}</td><td>{{ $item->location }}</td><td>{{ $item->status }}</td><td><a class="btn" href="{{ route('portfolios.edit',$item) }}">Edit</a></td></tr>@endforeach</tbody></table>{{ $portfolios->links() }}</div>
@endsection
