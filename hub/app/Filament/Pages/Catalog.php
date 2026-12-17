<?php

namespace App\Filament\Pages;

use App\Jobs\SyncPackage;
use Filament\Pages\Page;
use Illuminate\Support\Facades\DB;

class Catalog extends Page
{
    protected string $view = 'filament.catalog';

    public string $titleText = '';

    public string $content = '';

    public function publish(): void
    {
        $this->validate(['titleText' => 'required|max:180', 'content' => 'required|max:40000']);
        DB::table('blog_posts')->insert(['title' => $this->titleText, 'body' => $this->content, 'created_at' => now()]);
        $this->log('Published '.$this->titleText);
        $this->reset('titleText', 'content');
    }

    public function sync(int $id): void
    {
        abort_unless(auth()->user()->role === 'owner', 403);
        DB::table('packages')->find($id) ?? abort(404);
        SyncPackage::dispatch($id);
        $this->log("Queued sync $id");
    }

    public function toggle(int $id): void
    {
        abort_unless(auth()->user()->role === 'owner', 403);
        $row = DB::table('packages')->where('id', $id);
        $row->update(['visible' => ! $row->firstOrFail()->visible]);
        $this->log("Changed visibility $id");
    }

    private function log($action)
    {
        DB::table('audit_log')->insert(['title' => auth()->user()->email, 'body' => $action, 'created_at' => now()]);
    }
}
