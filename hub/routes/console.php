<?php

use App\Jobs\SyncPackage;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schedule;

Artisan::command('catalog:sync {--now}', function () {
    foreach (DB::table('packages')->pluck('id') as $id) {
        if ($this->option('now')) {
            try {
                SyncPackage::dispatchSync($id);
            } catch (Throwable $e) {
                $this->error($e->getMessage());
                $failed = true;
            }
        } else {
            SyncPackage::dispatch($id);
        }
    }

    return isset($failed) ? 1 : 0;
});
Schedule::command('catalog:sync')->everySixHours()->withoutOverlapping();
Artisan::command('catalog:import', function () {
    foreach (DB::table('packages')->get() as $p) {
        $root = base_path("../.audit/$p->slug");
        if (! is_file("$root/README.md")) {
            continue;
        }
        $ref = trim(substr(file_get_contents("$root/.git/HEAD"), 5));
        DB::table('packages')->where('id', $p->id)->update(['readme' => file_get_contents("$root/README.md"), 'sha' => trim(file_get_contents("$root/.git/$ref"))]);
    }
});
Artisan::command('catalog:owner {email}', function () {
    $email = $this->argument('email');
    $password = $this->secret('New password (16+ characters)');
    validator(compact('email', 'password'), ['email' => 'required|email|unique:users', 'password' => 'required|min:16'])->validate();
    User::forceCreate(compact('email', 'password') + ['role' => 'owner', 'name' => 'Imran Ahmed']);
});
