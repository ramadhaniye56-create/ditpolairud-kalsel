<?php

use App\Http\Controllers\DocumentController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\UserController;
use App\Models\AuditLog;
use App\Models\Document;
use App\Models\News;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;

Route::view('/', 'public.home')->name('home');

Route::middleware(['auth'])->prefix('admin')->group(function () {
    Route::view('/dashboard', 'admin.dashboard')->name('admin.dashboard');

    Route::middleware('role:super_admin,admin_humas,operator')->group(function () {
        Route::resource('news', NewsController::class)->only(['index', 'store', 'destroy']);
        Route::resource('media', MediaController::class)->only(['index', 'store', 'destroy']);
        Route::resource('portfolios', PortfolioController::class);
    });

    Route::middleware('role:super_admin,admin_ppid')->group(function () {
        Route::resource('documents', DocumentController::class)->only(['index', 'store', 'destroy']);
    });

    Route::middleware('role:super_admin')->group(function () {
        Route::resource('users', UserController::class)->only(['index', 'store', 'destroy']);
        Route::get('/audit-logs', function () {
            $logs = AuditLog::with('user')->latest()->paginate(30);

            return view('admin.audit.index', ['logs' => $logs]);
        })->name('admin.audit.index');
    });
});

Route::get('/login', function () {
    return view('auth.login');
})->middleware('guest')->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    $credentials['is_active'] = true;

    $key = 'login:'.$request->ip().':'.strtolower($credentials['email']);
    if (RateLimiter::tooManyAttempts($key, 5)) {
        $seconds = RateLimiter::availableIn($key);

        return back()->withErrors(['email' => "Terlalu banyak percobaan. Coba lagi dalam {$seconds} detik."]);
    }

    if (Auth::attempt($credentials)) {
        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended('/admin/dashboard');
    }

    RateLimiter::hit($key, 60);

    return back()->withErrors(['email' => 'Email atau password tidak valid.']);
})->middleware('guest')->name('login.submit');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/');
})->middleware('auth')->name('logout');

Route::get('/berita', function () {
    return view('public.news', ['news' => News::where('status', 'published')->latest('published_at')->paginate(12)]);
})->name('public.news');

Route::get('/berita/{news:slug}', function (News $news) {
    abort_unless($news->status === 'published', 404);

    return view('public.news-detail', ['news' => $news]);
})->name('public.news.detail');

Route::get('/portofolio', function () {
    return view('public.portfolios', ['portfolios' => Portfolio::where('status', 'published')->latest('activity_date')->paginate(12)]);
})->name('public.portfolios');

Route::get('/portofolio/{portfolio:slug}', function (Portfolio $portfolio) {
    abort_unless($portfolio->status === 'published', 404);

    return view('public.portfolio-detail', ['portfolio' => $portfolio]);
})->name('public.portfolio.detail');

Route::get('/ppid', function () {
    $documents = Document::query()->where('is_public', true)->latest()->paginate(20);

    return view('public.ppid', ['documents' => $documents]);
})->name('public.ppid');

Route::get('/pencarian', function (Request $request) {
    $query = trim((string) $request->query('q'));
    $news = collect();
    $portfolios = collect();

    if ($query !== '') {
        $news = News::where('status', 'published')
            ->where(function ($builder) use ($query) {
                $builder->where('title', 'like', "%{$query}%")
                    ->orWhere('excerpt', 'like', "%{$query}%")
                    ->orWhere('content', 'like', "%{$query}%");
            })
            ->latest('published_at')->limit(20)->get();

        $portfolios = Portfolio::where('status', 'published')
            ->where(function ($builder) use ($query) {
                $builder->where('title', 'like', "%{$query}%")
                    ->orWhere('description', 'like', "%{$query}%")
                    ->orWhere('location', 'like', "%{$query}%");
            })
            ->latest('activity_date')->limit(20)->get();
    }

    return view('public.search', compact('query', 'news', 'portfolios'));
})->name('public.search');

Route::get('/robots.txt', function () {
    return response("User-agent: *\nAllow: /\nDisallow: /admin/\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
});

Route::get('/sitemap.xml', function () {
    $urls = [url('/'), url('/berita'), url('/portofolio'), url('/ppid'), url('/pencarian')];
    foreach (News::where('status', 'published')->get() as $item) {
        $urls[] = route('public.news.detail', $item);
    }
    foreach (Portfolio::where('status', 'published')->get() as $item) {
        $urls[] = route('public.portfolio.detail', $item);
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?><urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
    foreach ($urls as $url) {
        $xml .= '<url><loc>'.htmlspecialchars($url, ENT_XML1).'</loc></url>';
    }
    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'application/xml']);
});
