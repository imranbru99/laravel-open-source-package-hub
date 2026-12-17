@php
$names=['tarikh'=>'Calendars and dates','drutogoti'=>'Laravel performance','laravel-ai-hub'=>'AI integrations','laravel-unicode-pdf'=>'Multilingual documents','laravel-attendance-hub'=>'Attendance devices','laravel-role-matrix'=>'Roles and permissions','laravel-admin-panel'=>'Admin interfaces','laravel-filament-master'=>'Filament resources','laravel-universal-slug'=>'Multilingual URLs','laravel-webshell'=>'Server management','laravel-ai-catalog'=>'Product catalogs','laravel-ai-ocr'=>'Document extraction','laravel-blueprint-studio'=>'Visual modeling'];
$title=$p?->slug??($page==='/'?'Open source for Laravel':Str::headline(str_replace('/',' ',$page)));
@endphp
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ $title }} · Imran Dev BD</title><meta name="description" content="{{ $title }} — PHP and Laravel packages by Imran Ahmed"><meta property="og:title" content="{{ $title }}"><link rel="canonical" href="{{ url()->current() }}">
<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'WebPage','name'=>$title,'url'=>url()->current()],JSON_HEX_TAG) !!}</script>
@vite(['resources/css/app.css','resources/js/app.js'])</head>
<body x-data="{dark:localStorage.theme==='dark'}" :class="{dark}"><header><nav><a class="brand" href="/"><b>〈/〉</b> Imran Dev BD</a>
@foreach(['packages','changelog','metrics','contribute'] as $n)<a href="/{{$n}}">{{ucfirst($n)}}</a>@endforeach
<button aria-label="Toggle color theme" @click="dark=!dark;localStorage.theme=dark?'dark':'light'">◐</button><a href="https://github.com/imranbru99">GitHub ↗</a></nav></header>
<main>
@if(session('notice'))<p role="status">{{session('notice')}}</p>@endif
@if($page==='/')
<section class="hero"><svg viewBox="0 0 390 300" aria-hidden="true"><defs><g id="box" stroke="#a8e7bb" stroke-width="1.5" stroke-linejoin="round"><path fill="#205743" d="M0 42 72 0 144 42 72 84Z"/><path fill="#143f34" d="M0 42v82l72 42V84Z"/><path fill="#0e3029" d="M72 84v82l72-42V42Z"/><path fill="none" d="M36 21l72 42v30l12-7V56L48 14"/></g></defs>
<g stroke="#528572" stroke-dasharray="4 6"><path d="M0 200L350 0M0 100L350 300M40 300L390 100M40 0L390 200"/></g>
<use href="#box" x="42" y="86"/><use href="#box" x="201" y="86"/><use href="#box" x="121" y="132"/><use href="#box" x="121" y="14"/><path fill="#cef88e" d="M122 56l71-41 71 41-71 41Z"/><text x="167" y="65" fill="#143f34" font-size="28" font-weight="bold">&lt;/&gt;</text></svg>
<small>IMRAN AHMED &nbsp; / &nbsp; OPEN SOURCE</small><h1>Laravel packages<br>for <em>real projects.</em></h1><p>Explore PHP tools, read the docs and find your next contribution.</p><a class="cta" href="#directory">Browse packages ↓</a></section>
@else
<h1>{{$title}}</h1>
@endif
@if($p)
<nav>@foreach(['overview','docs','examples','releases'] as $s)<a href="/packages/{{$p->slug}}{{$s==='overview'?'':'/'.$s}}">{{ucfirst($s)}}</a>@endforeach<a href="{{$p->repo}}">GitHub ↗</a><a href="https://packagist.org/packages/imrandevbd/{{$p->slug}}">Packagist ↗</a></nav>
@endif
@if(in_array($page,['/','packages','metrics']))
<div id="directory"><h2>{{$page==='metrics'?'Source snapshots':'Package directory'}}</h2><form><input type="search" aria-label="Search packages and README files" placeholder="Search packages and docs    /" name="q" value="{{$q}}" @keydown.window.slash="if(!['INPUT','TEXTAREA'].includes($event.target.tagName)){ $event.preventDefault(); $el.focus() }"><button>Search</button></form></div>
@if($page==='metrics')<a href="/metrics/methodology">How metrics are collected →</a>@endif
<div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
@forelse($packages as $pkg)
<article><a href="/packages/{{$pkg->slug}}"><div class="flex justify-between items-center"><strong>{{strtoupper(substr(str_replace('laravel-','',$pkg->slug),0,2))}}</strong><span>↗</span></div><h3>{{$pkg->slug}}</h3><p>{{$names[$pkg->slug]??''}}</p></a>
@if($page==='metrics')@include('metrics',['id'=>$pkg->id])
@else<div class="line"><a href="/packages/{{$pkg->slug}}/docs">Documentation →</a><a href="{{$pkg->repo}}">Source ↗</a></div>@endif</article>
@empty<p>No packages matched. <a href="/packages">Clear search</a></p>@endforelse</div>
@elseif($page==='overview')
<h2>{{$names[$p->slug]??''}}</h2>@if($p->version) <pre x-data="{copied:false}"><button class="float-right" @click="await navigator.clipboard.writeText($refs.cmd.textContent);copied=true" x-text="copied?'Copied':'Copy'"></button><code x-ref="cmd">composer require imrandevbd/{{$p->slug}}</code></pre> @else <p>Stable installation instructions are unavailable. Check the repository for development versions.</p> @endif
<h2>Latest stable release · {{$p->version??'Not available'}}</h2>
@foreach(json_decode($p->requirements??'[]',true) as $name=>$constraint)<p>{{$name}} &nbsp; <code>{{$constraint}}</code></p>@endforeach
<h2>Metrics</h2>@include('metrics',['id'=>$p->id])
@elseif($page==='docs')
<p>Repository README · default branch · <a href="{{$p->repo}}">View source ↗</a></p>
<div class="docs" x-ignore>{!! \App\Readme::render($p) !!}</div>
<form method="post" action="/feedback/{{$p->slug}}">@csrf Was this page helpful? <button name="vote" value="yes">Yes</button> <button name="vote" value="no">No</button></form>
@elseif($page==='contact')
<form method="post">@csrf<label>Email<input required type="email" name="email"></label><input hidden name="website" tabindex="-1"><label>Message<textarea required name="message"></textarea></label><button>Send message</button>{{ $errors->first() }}</form>
@elseif(in_array($page,['roadmap','blog','examples','releases','changelog','contribute']))
@if($page==='changelog')<a href="/changelog.rss">Subscribe via RSS</a>@endif
@if($page==='contribute')<p>Choose an open issue, discuss your approach with the maintainer and submit a focused pull request with tests.</p>@endif
@forelse($items as $i)<article>@if(isset($i->url))<a href="{{$i->url}}">{{$packages->firstWhere('id',$i->package_id)?->slug}} · {{$i->title}} ↗</a>@else<h2>{{$i->title}}</h2>@endif<p class="whitespace-pre-wrap">{{$i->body??''}}</p></article>@empty<p>Not available</p>@endforelse
@else
<p>{{['about'=>'Imran Ahmed maintains PHP and Laravel packages under the imrandevbd vendor name.','metrics/methodology'=>'Downloads, monthly and daily downloads, and dependents come directly from Packagist. Stars and forks use GitHub repository counts. We display the latest successful observation for each field and flag observations older than 48 hours.','security'=>'Report vulnerabilities privately to me@imrandev.bd. Please omit secrets and personal information.','code-of-conduct'=>'Treat contributors with respect. Harassment and discrimination are unacceptable. Report concerns privately to me@imrandev.bd.','privacy'=>'The site stores contact emails, messages and documentation votes. Session cookies support form security. Contact me@imrandev.bd to request deletion.','terms'=>'Check the license in each repository before using or redistributing its code.'][$page]}}</p>
@endif
</main><footer>@foreach(['about','contact','blog','roadmap','security','code-of-conduct','privacy','terms'] as $link)<a href="/{{$link}}">{{Str::headline($link)}}</a>@endforeach</footer></body></html>

