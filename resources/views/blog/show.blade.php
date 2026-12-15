@extends('layouts.app')

@section('content')
<article class="mx-auto max-w-3xl px-5 py-16 lg:py-24">
    <a href="{{ url('/#blog') }}" class="text-sm font-semibold text-cobalt hover:underline">← Back to portfolio</a>
    <p class="mt-6 text-sm font-medium text-muted">{{ $post->published_at->format('F d, Y') }}</p>
    <h1 class="mt-2 font-display text-3xl font-bold tracking-tight text-ink sm:text-5xl">{{ $post->title }}</h1>
    <p class="mt-4 text-lg text-muted">{{ $post->excerpt }}</p>

    <div class="mt-10 space-y-5 border-t border-rule pt-8 text-[1.02rem] leading-relaxed text-ink/90 whitespace-pre-line">
        {{ $post->body }}
    </div>
</article>
@endsection
