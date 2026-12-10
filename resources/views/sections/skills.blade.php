<section id="skills" class="border-y border-rule bg-sheet/70">
    <div class="mx-auto max-w-6xl px-5 py-16 lg:py-24">
        <div class="max-w-2xl">
            <span class="inline-block rounded-full bg-signal/15 px-3 py-1 text-xs font-bold uppercase tracking-wider text-amber-800">Tech Stack</span>
            <h2 class="section-title mt-3">Tools I work with</h2>
            <p class="mt-3 text-lg text-muted">A focused stack I use every day to ship reliable production software.</p>
        </div>

        <div class="mt-10 grid gap-5 sm:grid-cols-2">
            @foreach ($p['skills'] as $group => $items)
                <div class="rounded-3xl border border-rule bg-sheet p-6 shadow-xs transition-all hover:shadow-md">
                    <h3 class="font-display text-lg font-bold text-ink">{{ $group }}</h3>
                    <div class="mt-4 flex flex-wrap gap-2">
                        @foreach ($items as $skill)
                            <span class="rounded-full border border-rule bg-paper px-3.5 py-1.5 text-sm font-medium text-ink transition-colors hover:border-cobalt/40 hover:bg-cobalt/5">
                                {{ $skill }}
                            </span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
