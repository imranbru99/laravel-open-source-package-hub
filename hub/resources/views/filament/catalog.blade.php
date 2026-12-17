<x-filament-panels::page>
<form wire:submit="publish">
<x-filament::input.wrapper><x-filament::input wire:model="titleText" placeholder="Post title" required /></x-filament::input.wrapper>
<textarea wire:model="content" required placeholder="Article text" style="width:100%;padding:1rem"></textarea>
@foreach($errors->all() as $error)<p>{{$error}}</p>@endforeach
<x-filament::button type="submit">Publish article</x-filament::button></form>
@if(auth()->user()->role==='owner')
@foreach(DB::table('packages')->get() as $row)
<div>{{$row->slug}} <x-filament::button wire:click="sync({{$row->id}})">Sync</x-filament::button> <x-filament::button wire:click="toggle({{$row->id}})">{{$row->visible?'Hide':'Show'}}</x-filament::button></div>
@endforeach
@endif
@foreach(auth()->user()->role==='owner'?['sync_runs','feedback','contact_messages','audit_log']:['feedback','sync_runs'] as $table)
<x-filament::section :heading="Str::headline($table)">
@foreach(DB::table($table)->latest('id')->limit(50)->get() as $item)<p>{{$item->created_at}} · {{$item->title}} — {{$item->body}}</p>@endforeach
</x-filament::section>
@endforeach
</x-filament-panels::page>
