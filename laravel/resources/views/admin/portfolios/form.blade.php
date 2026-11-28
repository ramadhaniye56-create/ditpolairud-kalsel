@extends('admin.layout')
@section('title', $portfolio ? 'Edit Portofolio' : 'Tambah Portofolio')
@section('content')
<div class="panel"><form class="form-grid" method="POST" action="{{ $portfolio ? route('portfolios.update',$portfolio) : route('portfolios.store') }}" enctype="multipart/form-data">@csrf@if($portfolio)@method('PUT')@endif
<label>Judul<input name="title" value="{{ old('title',$portfolio->title ?? '') }}" required></label>
<label>Kategori<select name="category" required><option value="Operasi">Operasi</option><option value="SAR">SAR</option><option value="Patroli">Patroli</option><option value="Binmas Air">Binmas Air</option><option value="Prestasi">Prestasi</option><option value="Armada">Armada</option></select></label>
<label>Lokasi<input name="location" value="{{ old('location',$portfolio->location ?? '') }}"></label>
<label>Tanggal Kegiatan<input type="date" name="activity_date" value="{{ old('activity_date',$portfolio?->activity_date?->format('Y-m-d')) }}"></label>
<label>Status<select name="status"><option value="draft">Draft</option><option value="published">Dipublikasi</option><option value="archived">Diarsipkan</option></select></label>
<label>Gambar Utama<input type="file" name="featured_image" accept="image/*"></label>
<label class="full">Deskripsi<textarea name="description" required>{{ old('description',$portfolio->description ?? '') }}</textarea></label>
<div class="full"><button class="btn gold">Simpan Portofolio</button><a class="btn" href="{{ route('portfolios.index') }}" style="margin-left:8px">Batal</a></div></form></div>
@endsection
