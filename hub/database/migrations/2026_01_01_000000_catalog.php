<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function ($t) {
            $t->string('role')->nullable();
            $t->text('app_authentication_secret')->nullable();
        });
        Schema::create('packages', function ($t) {
            $t->id();
            $t->string('slug')->unique();
            $t->string('repo')->unique();
            $t->boolean('visible')->default(true);
            $t->text('tagline')->nullable();
            $t->string('version')->nullable();
            $t->json('requirements')->nullable();
            $t->longText('readme')->nullable();
            $t->string('sha')->nullable();
            $t->timestamps();
        });
        foreach (json_decode(file_get_contents(database_path('catalog.json'))) as $slug => $repo) {
            DB::table('packages')->insert(compact('slug', 'repo'));
        }
        Schema::create('metric_snapshots', function ($t) {
            $t->id();
            $t->foreignId('package_id')->constrained();
            $t->string('key');
            $t->unsignedBigInteger('value');
            $t->string('source_url');
            $t->timestamp('fetched_at');
            $t->index(['package_id', 'key', 'id']);
        });
        foreach (['doc_pages', 'examples', 'releases', 'repo_issues', 'contributors', 'package_versions', 'milestones'] as $table) {
            Schema::create($table, function ($t) {
                $t->id();
                $t->foreignId('package_id')->constrained();
                $t->string('title');
                $t->text('url');
                $t->longText('body')->nullable();
                $t->string('sha')->nullable();
                $t->timestamp('published_at')->nullable();
            });
        }
        foreach (['sync_runs', 'blog_posts', 'contact_messages', 'feedback', 'audit_log', 'settings', 'redirects'] as $table) {
            Schema::create($table, function ($t) {
                $t->id();
                $t->string('title');
                $t->longText('body')->nullable();
                $t->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach (explode(' ', 'sync_runs blog_posts contact_messages feedback audit_log settings redirects doc_pages examples releases repo_issues contributors package_versions milestones metric_snapshots packages') as $table) {
            Schema::dropIfExists($table);
        }
        Schema::table('users', fn ($t) => $t->dropColumn(['role', 'app_authentication_secret']));
    }
};
