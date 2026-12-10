<section id="process" class="border-y border-rule bg-sheet/70">
    <div class="mx-auto max-w-6xl px-5 py-16 lg:py-24">
        <div class="max-w-2xl">
            <span class="inline-block rounded-full bg-cobalt/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-cobalt">Process</span>
            <h2 class="section-title mt-3">How I work</h2>
            <p class="mt-3 text-lg text-muted">A clear, milestone-driven process so you always know what is being built and when it ships.</p>
        </div>

        @php
            $steps = [
                [
                    'num' => '01',
                    'title' => 'Discovery',
                    'desc' => 'We map your current workflow, spreadsheets, and pain points in a 20-minute call.',
                ],
                [
                    'num' => '02',
                    'title' => 'Scope & Design',
                    'desc' => 'You get a clear feature list, database structure, and fixed-milestone timeline.',
                ],
                [
                    'num' => '03',
                    'title' => 'Build in Milestones',
                    'desc' => 'I build and share working modules every week so you can test with your team early.',
                ],
                [
                    'num' => '04',
                    'title' => 'Deploy & Support',
                    'desc' => 'Full deployment to your server, staff training, source code handoff, and ongoing support.',
                ],
            ];
        @endphp

        <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($steps as $step)
                <div class="card-3d rounded-3xl border border-rule bg-sheet p-6 shadow-xs">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-2xl bg-signal/20 font-display text-sm font-extrabold text-amber-900">
                        {{ $step['num'] }}
                    </span>
                    <h3 class="mt-5 font-display text-xl font-bold text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-2.5 text-sm leading-relaxed text-muted">{{ $step['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
