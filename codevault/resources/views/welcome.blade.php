@extends('layouts.app')
@section('title','A home for your best code')
@section('content')
<section class="hero"><div><span class="eyebrow">YOUR PERSONAL DEVELOPER LIBRARY</span><h1>Good code deserves<br><em>a place to live.</em></h1><p>Save useful snippets, organise your knowledge, and find the right solution when you need it.</p><div class="actions"><a class="button" href="{{ route('snippets.index') }}">Explore snippets</a><a class="button ghost" href="{{ route('register') }}">Create free account</a></div><div class="hero-note">Built for developers. Powered by your ideas.</div></div><div class="code-window"><div class="window-head"><i></i><i></i><i></i><span>array-helper.php</span></div><pre><code><b>function</b> groupByKey($items, $key) {
    $groups = [];

    <b>foreach</b> ($items as $item) {
        $groups[$item[$key]][] = $item;
    }

    <b>return</b> $groups;
}</code></pre><div class="window-foot"><span>PHP</span><span>Reusable utility · 2 min read</span></div></div></section>
<section class="section-head"><div><span class="eyebrow">COMMUNITY LIBRARY</span><h2>Recently shared snippets</h2></div><a class="text-link" href="{{ route('snippets.index') }}">Browse all →</a></section>
<div class="grid">@forelse($snippets as $snippet)<article class="snippet-card"><div class="card-meta"><span class="pill">{{ $snippet->language }}</span><span>{{ $snippet->category }}</span></div><h3><a href="{{ route('snippets.show',$snippet) }}">{{ $snippet->title }}</a></h3><p>{{ $snippet->description }}</p><div class="card-bottom"><a href="{{ route('profiles.show',$snippet->user) }}">@{{ $snippet->user->username }}</a><a href="{{ route('snippets.show',$snippet) }}">View snippet →</a></div></article>@empty<div class="empty">The library is warming up. Create an account and add the first snippet.</div>@endforelse</div>
@endsection