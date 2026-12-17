<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class SyncPackage implements ShouldBeUnique, ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 180;

    public function __construct(public int $id) {}

    public function uniqueId(): string
    {
        return (string) $this->id;
    }

    public function backoff(): array
    {
        return [60, 600, 3600];
    }

    private function fetch(string $url)
    {
        $key = 'source:'.sha1($url);
        [$etag,$old] = Cache::get($key, [null, null]);
        $http = Http::withUserAgent('ImranDevBD/1.0 (me@imrandev.bd)')->timeout(20)->withoutRedirecting();
        if (str_starts_with($url, 'https://api.github.com/') && $token = config('services.github.token')) {
            $http->withToken($token);
        }
        if ($etag) {
            $http->withHeaders(['If-None-Match' => $etag]);
        }
        $res = $http->get($url);
        if ($res->status() === 304) {
            return $old;
        }
        $res->throw();
        throw_unless($res->ok(), new \RuntimeException('Unexpected response'));
        $data = $res->json();
        if ($tag = $res->header('ETag')) {
            Cache::put($key, [$tag, $data], 86400);
        }

        return $data;
    }

    private function metrics($url, $data)
    {
        foreach ($data as $key => $value) {
            if (is_int($value) && $value >= 0) {
                DB::table('metric_snapshots')->insert(['package_id' => $this->id, 'key' => $key, 'value' => $value, 'source_url' => $url, 'fetched_at' => now()]);
            }
        }
    }

    private function replace($table, $rows)
    {
        DB::transaction(function () use ($table, $rows) {
            DB::table($table)->where('package_id', $this->id)->delete();
            foreach ($rows as $row) {
                DB::table($table)->insert(['package_id' => $this->id] + $row);
            }
        });
    }

    public function handle(): void
    {
        $q = DB::table('packages')->where('id', $this->id);
        $p = $q->firstOrFail();
        $api = str_replace('https://github.com/', 'https://api.github.com/repos/', $p->repo);
        $url = "https://packagist.org/packages/imrandevbd/$p->slug.json";
        $errors = [];
        foreach ([
            'Packagist' => function () use ($url, $q) {
                $a = $this->fetch($url)['package'];
                $this->metrics($url, ['downloads' => $a['downloads']['total'] ?? null, 'monthly' => $a['downloads']['monthly'] ?? null, 'daily' => $a['downloads']['daily'] ?? null, 'dependents' => $a['dependents'] ?? null]);
                $versions = collect($a['versions'])->filter(fn ($v) => preg_match('/^v?\d+(\.\d+){1,3}$/', $v['version']))->sort(fn ($a, $b) => version_compare(ltrim($b['version'], 'v'), ltrim($a['version'], 'v')));
                if ($v = $versions->first()) {
                    $q->update(['version' => $v['version'], 'requirements' => json_encode($v['require'] ?? []), 'updated_at' => now()]);
                }
                $this->replace('package_versions', $versions->map(fn ($v) => ['title' => $v['version'], 'url' => $url, 'body' => json_encode($v['require'] ?? []), 'sha' => $v['source']['reference'] ?? null]));
            },
            'GitHub' => function () use ($api) {
                $a = $this->fetch($api);
                $this->metrics($api, ['stars' => $a['stargazers_count'] ?? null, 'forks' => $a['forks_count'] ?? null]);
            },
            'README' => function () use ($api, $q) {
                $a = $this->fetch("$api/readme");
                $q->update(['readme' => base64_decode($a['content']), 'sha' => $a['sha']]);
            },
            'Releases' => function () use ($api) {
                $this->replace('releases', collect($this->fetch("$api/releases"))->reject(fn ($r) => $r['draft'])->map(fn ($r) => ['title' => $r['tag_name'], 'url' => $r['html_url'], 'body' => $r['body'], 'published_at' => date('Y-m-d H:i:s', strtotime($r['published_at']))]));
            },
            'Issues' => function () use ($api) {
                $this->replace('repo_issues', collect($this->fetch("$api/issues"))->reject(fn ($i) => isset($i['pull_request']))->map(fn ($i) => ['title' => $i['title'], 'url' => $i['html_url']]));
            },
            'Roadmap' => function () use ($api) {
                $this->replace('milestones', collect($this->fetch("$api/milestones"))->map(fn ($i) => ['title' => $i['title'], 'url' => $i['html_url']]));
            },
        ] as $source => $work) {
            try {
                $work();
            } catch (\Throwable $e) {
                $errors[] = $source.' '.$e->getCode();
                report($e);
            }
        }
        DB::table('sync_runs')->insert(['title' => $p->slug, 'body' => implode(', ', $errors) ?: 'OK', 'created_at' => now()]);
        if ($errors) {
            throw new \RuntimeException(implode(', ',$errors));
        }
    }
}
