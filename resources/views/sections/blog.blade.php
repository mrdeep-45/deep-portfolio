<section id="blog" class="mx-auto max-w-6xl px-5 py-16 lg:py-24">
    <div class="max-w-2xl">
        <span class="inline-block rounded-full bg-cobalt/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-cobalt">Blog</span>
        <h2 class="section-title mt-3">Articles &amp; insights</h2>
        <p class="mt-3 text-lg text-muted">Practical notes on custom CRM, ERP architecture, and Laravel development.</p>
    </div>

    <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($posts as $post)
            <article class="card-3d flex flex-col justify-between rounded-3xl border border-rule bg-sheet p-6 shadow-xs">
                <div>
                    <p class="text-xs font-semibold text-muted">{{ $post->published_at->format('M d, Y') }}</p>
                    <h3 class="mt-2 font-display text-xl font-bold text-ink">
                        <a href="{{ route('blog.show', $post->slug) }}" class="hover:text-cobalt">{{ $post->title }}</a>
                    </h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-muted">{{ $post->excerpt }}</p>
                </div>
                <a href="{{ route('blog.show', $post->slug) }}" class="mt-5 inline-flex items-center gap-1 text-sm font-semibold text-cobalt hover:underline">
                    Read article →
                </a>
            </article>
        @endforeach
    </div>
</section>
