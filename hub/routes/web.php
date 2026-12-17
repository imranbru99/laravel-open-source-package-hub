<?php

use App\Jobs\SyncPackage;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::post('/hooks/github', function (Request $r) {
    $secret = config('services.github.secret');
    abort_unless($secret && hash_equals('sha256='.hash_hmac('sha256', $r->getContent(), $secret), (string) $r->header('X-Hub-Signature-256')), 403);
    $p = DB::table('packages')->where('repo', 'https://github.com/'.$r->input('repository.full_name'))->firstOrFail();
    if (in_array($r->header('X-GitHub-Event'), ['push', 'release', 'issues'], true)) {
        SyncPackage::dispatch($p->id);
    }

    return response()->noContent();
})->withoutMiddleware(PreventRequestForgery::class)->middleware('throttle:60,1');
Route::post('/contact', function (Request $r) {
    $a = $r->validate(['email' => 'required|email|max:200', 'message' => 'required|string|max:4000', 'website' => 'prohibited']);
    DB::table('contact_messages')->insert(['title' => $a['email'], 'body' => $a['message'], 'created_at' => now()]);

    return back()->with('notice', 'Message received.');
})->middleware('throttle:4,10');
Route::post('/feedback/{slug}', function (Request $r, $slug) {
    $p = DB::table('packages')->where('slug', $slug)->where('visible', true)->firstOrFail();
    DB::table('feedback')->insert(['title' => $p->slug, 'body' => $r->validate(['vote' => 'required|in:yes,no'])['vote'], 'created_at' => now()]);

    return back()->with('notice', 'Thank you for your feedback.');
})->middleware('throttle:8,1');

Route::get('/llms.txt', fn () => response(DB::table('packages')->where('visible', true)->get()->map(fn ($p) => "- [$p->slug](".url("/packages/$p->slug").')')->prepend('# Imran Dev BD')->implode("\n"), 200, ['Content-Type' => 'text/plain']));
Route::get('/sitemap.xml', fn () => response('<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9"><url><loc>'.e(url('/')).'</loc></url>'.DB::table('packages')->where('visible', true)->get()->map(fn ($p) => '<url><loc>'.e(url("/packages/$p->slug")).'</loc></url>')->implode('').'</urlset>', 200, ['Content-Type' => 'application/xml']));
Route::get('/changelog.rss', function () {
    $items = DB::table('releases')->join('packages', 'packages.id', 'package_id')->where('visible', true)->latest('published_at')->limit(50)->get()->map(fn ($i) => '<item><title>'.e("$i->slug $i->title").'</title><link>'.e($i->url).'</link></item>')->implode('');

    return response('<rss version="2.0"><channel><title>Imran Dev BD</title><description>Package releases</description><link>'.e(url('/changelog')).'</link>'.$items.'</channel></rss>', 200, ['Content-Type' => 'application/rss+xml']);
});
Route::get('/{path?}', function (Request $r) {
    $page = $r->path();
    $p = null;
    $all = DB::table('packages')->where('visible', true)->orderBy('slug');
    if ($r->is('packages/*')) {
        $p = (clone $all)->where('slug', $r->segment(2))->firstOrFail();
        $page = $r->segment(3, 'overview');
        abort_unless(in_array($page, ['overview', 'docs', 'examples', 'releases']) && count($r->segments()) <= 3, 404);
    } else {
        abort_unless(in_array($page, ['/', 'packages', 'metrics', 'metrics/methodology', 'changelog', 'contribute', 'roadmap', 'security', 'code-of-conduct', 'blog', 'about', 'contact', 'privacy', 'terms']), 404);
    }
    $q = trim(substr($r->string('q')->toString(), 0, 100));
    if ($q && ! $p) {
        $all->where(fn ($b) => $b->whereLike('slug', "%$q%")->orWhereLike('readme', "%$q%"));
    }
    $packages = $all->get(['id', 'slug', 'version', 'repo']);
    $ids = $p ? [$p->id] : $packages->pluck('id');
    $metrics = DB::table('metric_snapshots')->whereIn('id', DB::table('metric_snapshots')->selectRaw('MAX(id)')->whereIn('package_id', $ids)->groupBy('package_id', 'key'))->get()->groupBy('package_id');
    $table = ['changelog' => 'releases', 'releases' => 'releases', 'roadmap' => 'milestones', 'contribute' => 'repo_issues', 'examples' => 'examples'][$page] ?? null;
    $items = $table ? DB::table($table)->whereIn('package_id', $ids)->orderByDesc('published_at')->get() : DB::table('blog_posts')->latest('id')->get();

    return response()->view('hub', compact('p', 'page', 'packages', 'metrics', 'items', 'q'))->header('X-Content-Type-Options','nosniff')->header('X-Frame-Options','DENY')->header('Referrer-Policy','strict-origin-when-cross-origin');
})->where('path','.*');
