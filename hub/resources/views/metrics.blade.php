@foreach(['downloads','monthly','daily','dependents','stars','forks'] as $key)
@php($m=$metrics->get($id,collect())->firstWhere('key',$key))
<div class="line">{{ucfirst($key)}} @if($m)<a href="{{$m->source_url}}">{{number_format($m->value)}} · {{str_contains($m->source_url,'github')?'GitHub':'Packagist'}} ↗<br>{{$m->fetched_at}} UTC {{now()->subHours(48)->gt($m->fetched_at)?'· Stale':''}}</a>@else Not available @endif</div>
@endforeach
