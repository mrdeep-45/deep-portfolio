<section id="feedback" class="border-y border-rule bg-sheet">
    <div class="mx-auto max-w-6xl px-5 py-20 lg:py-24">
        <div class="max-w-2xl">
            <h2 class="section-title">What clients say</h2>
        </div>

        <div class="mt-12 grid gap-10 md:grid-cols-3">
            @foreach ($testimonials as $t)
                <figure class="flex flex-col border-l-4 border-cobalt pl-6">
                    <blockquote class="font-display text-xl font-medium leading-snug tracking-tight">
                        {{ $t['quote'] }}
                    </blockquote>
                    <figcaption class="mt-5">
                        <p class="font-semibold">{{ $t['name'] }}</p>
                        <p class="text-muted">{{ $t['role'] }}</p>
                    </figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>
