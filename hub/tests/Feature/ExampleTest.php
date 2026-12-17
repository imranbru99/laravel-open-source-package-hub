<?php

namespace Tests\Feature;

use App\Jobs\SyncPackage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_pages(): void
    {
        foreach (explode(' ', '/ /admin/login /packages /packages?q=tarikh /packages/tarikh /packages/tarikh/examples /packages/tarikh/releases /metrics /metrics/methodology /roadmap /contribute /blog /contact /about /security /terms /privacy /code-of-conduct /changelog /changelog.rss /llms.txt /sitemap.xml') as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/packages/unknown')->assertNotFound();
    }

    public function test_docs_and_visibility(): void
    {
        DB::table('packages')->where('slug', 'tarikh')->update(['readme' => '# Calendar'.PHP_EOL.PHP_EOL.'<script>alert(1)</script>']);
        $this->get('/packages/tarikh/docs')->assertOk()->assertSee('Calendar')->assertDontSee('alert(1)');
        DB::table('packages')->where('slug', 'tarikh')->update(['visible' => false]);
        $this->get('/packages/tarikh')->assertNotFound();
    }

    public function test_hook(): void
    {
        Queue::fake();
        config(['services.github.secret' => 'test']);
        $data = ['repository' => ['full_name' => 'imranbru99/tarikh']];
        $this->postJson('/hooks/github', $data)->assertForbidden();
        $this->postJson('/hooks/github', $data, ['X-GitHub-Event' => 'push', 'X-Hub-Signature-256' => 'sha256='.hash_hmac('sha256', json_encode($data), 'test')])->assertNoContent();
        Queue::assertPushed(SyncPackage::class);
    }

    public function test_partial_sync(): void
    {
        Http::fake(['packagist.org/*' => Http::response(['package' => ['downloads' => ['total' => 34], 'versions' => []]]), '*' => Http::response([], 403)]);
        DB::table('metric_snapshots')->insert(['package_id' => 1, 'key' => 'stars', 'value' => 7, 'source_url' => 'https://api.github.com', 'fetched_at' => now()->subDays(3)]);
        try {
            (new SyncPackage(1))->handle();
            $this->fail();
        } catch (\RuntimeException $e) {
            $this->assertStringContainsString('GitHub 403', $e->getMessage());
        }
        $this->assertDatabaseCount('metric_snapshots', 2);
        $this->get('/metrics')->assertSee('Stale')->assertSee('34')->assertSee('Not available');
    }
}
