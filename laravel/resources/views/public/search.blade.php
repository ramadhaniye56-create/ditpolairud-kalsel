<!doctype html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pencarian - Ditpolairud</title><style>body{margin:0;font-family:Segoe UI,Arial;color:#183147}.header{background:#062d4f;color:white;padding:20px}.container{max-width:900px;margin:auto;padding:48px 20px}.search{display:flex}.search input{height:50px;flex:1;padding:0 14px;border:1px solid #dce5e8}.search button{border:0;background:#e6ad40;color:#062d4f;padding:0 22px;font-weight:bold}.result{border-bottom:1px solid #dce5e8;padding:18px 0}.result a{color:#0879bd;font-weight:bold;text-decoration:none}.result span{display:block;color:#667785;font-size:12px;margin-bottom:5px}</style></head><body><header class="header"><a href="{{ route('home') }}" style="color:white">← Beranda</a></header><main class="container"><h1>Pencarian Situs</h1><form class="search" method="GET" action="{{ route('public.search') }}"><input name="q" value="{{ $query }}" placeholder="Cari berita, portofolio, atau kegiatan"><button type="submit">Cari</button></form>@php
if ($query !== '') {
    echo '<h2>Hasil untuk ' . e($query) . '</h2>';
    foreach ($news as $item) {
        echo '<article class="result"><span>Berita</span><a href="'.e(route('public.news.detail',$item)).'">'.e($item->title).'</a></article>';
    }
    foreach ($portfolios as $item) {
        echo '<article class="result"><span>Portofolio</span><a href="'.e(route('public.portfolio.detail',$item)).'">'.e($item->title).'</a></article>';
    }
    if ($news->isEmpty() && $portfolios->isEmpty()) {
        echo '<p>Tidak ditemukan hasil yang sesuai.</p>';
    }
}
@endphp</main></body></html>
