<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\News;
use App\Models\Portfolio;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ditpolairud.go.id'],
            ['name' => 'Administrator Ditpolairud', 'password' => Hash::make('UbahPasswordSegera'), 'role' => 'super_admin', 'is_active' => true]
        );

        foreach ([
            ['name' => 'Operasi', 'slug' => 'operasi', 'type' => 'news'],
            ['name' => 'Patroli', 'slug' => 'patroli', 'type' => 'news'],
            ['name' => 'SAR', 'slug' => 'sar', 'type' => 'news'],
            ['name' => 'Binmas Air', 'slug' => 'binmas-air', 'type' => 'news'],
        ] as $category) {
            Category::updateOrCreate(['slug' => $category['slug']], $category);
        }

        // Seed representative news content
        foreach ([
            ['title' => 'Berita Operasi 1', 'slug' => 'berita-operasi-1', 'category_slug' => 'operasi', 'content' => 'Isi berita operasi 1'],
            ['title' => 'Berita Patroli 1', 'slug' => 'berita-patroli-1', 'category_slug' => 'patroli', 'content' => 'Isi berita patroli 1'],
            ['title' => 'Berita SAR 1', 'slug' => 'berita-sar-1', 'category_slug' => 'sar', 'content' => 'Isi berita SAR 1'],
            ['title' => 'Berita Binmas Air 1', 'slug' => 'berita-binmas-air-1', 'category_slug' => 'binmas-air', 'content' => 'Isi berita Binmas Air 1'],
        ] as $newsItem) {
            $category = Category::where('slug', $newsItem['category_slug'])->first();
            News::updateOrCreate(['slug' => $newsItem['slug']], [
                'title' => $newsItem['title'],
                'slug' => $newsItem['slug'],
                'category_id' => $category?->id,
                'excerpt' => $newsItem['content'],
                'content' => $newsItem['content'],
                'status' => 'published',
                'published_at' => now(),
            ]);
        }

        // Seed initial published activities and news records
        News::updateOrCreate(
            ['slug' => 'operasi-keselamatan-pelayaran-2026'],
            [
                'title' => 'Operasi Keselamatan Pelayaran 2026',
                'excerpt' => 'Ditpolairud memperkuat pengawasan dan edukasi keselamatan bagi pengguna transportasi perairan.',
                'content' => 'Ditpolairud Polda Kalimantan Selatan melaksanakan operasi keselamatan pelayaran melalui patroli terpadu, pemeriksaan dokumen, dan sosialisasi keselamatan kepada masyarakat pesisir.',
                'status' => 'published',
                'published_at' => now(),
                'author_id' => User::where('email', 'admin@ditpolairud.go.id')->value('id'),
            ]
        );

        foreach ([
            ['title' => 'Patroli Terintegrasi Sungai dan Laut', 'category' => 'Patroli', 'location' => 'Kota Banjarmasin', 'description' => 'Patroli terpadu untuk menjaga keamanan pelayaran dan ketertiban wilayah perairan.'],
            ['title' => 'Penanganan Kecelakaan Perairan', 'category' => 'SAR', 'location' => 'Kotabaru', 'description' => 'Kesiagaan petugas dalam pencarian, pertolongan, dan evakuasi kecelakaan perairan.'],
            ['title' => 'Edukasi Keselamatan Nelayan', 'category' => 'Binmas Air', 'location' => 'Tanah Laut', 'description' => 'Pembinaan masyarakat pesisir untuk meningkatkan kesadaran keselamatan berlayar.'],
        ] as $portfolio) {
            Portfolio::updateOrCreate(
                ['slug' => str($portfolio['title'])->slug()->toString()],
                array_merge($portfolio, ['slug' => str($portfolio['title'])->slug()->toString(), 'status' => 'published', 'activity_date' => now()->subDays(10)->toDateString()])
            );
        }

        // Seed representative portfolio content
        foreach ([
            ['title' => 'Portofolio Proyek 1', 'slug' => 'portofolio-proyek-1', 'category_slug' => 'Operasi', 'content' => 'Isi portofolio proyek 1'],
            ['title' => 'Portofolio Proyek 2', 'slug' => 'portofolio-proyek-2', 'category_slug' => 'Patroli', 'content' => 'Isi portofolio proyek 2'],
            ['title' => 'Portofolio Proyek 3', 'slug' => 'portofolio-proyek-3', 'category_slug' => 'SAR', 'content' => 'Isi portofolio proyek 3'],
            ['title' => 'Portofolio Proyek 4', 'slug' => 'portofolio-proyek-4', 'category_slug' => 'Binmas Air', 'content' => 'Isi portofolio proyek 4'],
        ] as $portfolioItem) {
            Portfolio::updateOrCreate(['slug' => $portfolioItem['slug']], [
                'title' => $portfolioItem['title'],
                'slug' => $portfolioItem['slug'],
                'category' => $portfolioItem['category_slug'],
                'description' => $portfolioItem['content'],
                'location' => 'Kalimantan Selatan',
                'activity_date' => now()->subDays(10)->toDateString(),
                'status' => 'published',
            ]);
        }
    }
}
