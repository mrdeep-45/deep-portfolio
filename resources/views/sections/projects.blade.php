<section id="work" class="mx-auto max-w-6xl px-5 py-16 lg:py-24">
    <div class="max-w-2xl">
        <span class="inline-block rounded-full bg-won/12 px-3 py-1 text-xs font-bold uppercase tracking-wider text-won">Case Studies</span>
        <h2 class="section-title mt-3">Selected projects</h2>
        <p class="mt-3 text-lg text-muted">Systems I built for real businesses, and what each one handles.</p>
    </div>

    @php
        $cardThemes = [
            'from-indigo-50 via-white to-amber-50/60 dark:from-slate-800/80 dark:via-slate-900 dark:to-indigo-950/60',
            'from-amber-50/70 via-white to-emerald-50/60 dark:from-slate-800/80 dark:via-slate-900 dark:to-emerald-950/50',
            'from-emerald-50/60 via-white to-indigo-50/60 dark:from-slate-800/80 dark:via-slate-900 dark:to-amber-950/40',
        ];
    @endphp

    <div class="mt-10 grid gap-7 lg:grid-cols-2">
        @foreach ($p['projects'] as $index => $project)
            @php $theme = $cardThemes[$index % count($cardThemes)]; @endphp
            <article class="group flex flex-col justify-between overflow-hidden rounded-3xl border border-rule bg-sheet shadow-xs transition-all duration-200 hover:-translate-y-1 hover:shadow-xl">
                {{-- Visual UI Preview Header --}}
                <div class="border-b border-rule bg-gradient-to-br {{ $theme }} p-6">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full border border-rule bg-sheet px-3 py-1 text-xs font-semibold text-ink shadow-2xs">
                            {{ $project['industry'] }}
                        </span>
                        <div class="flex gap-1.5" aria-hidden="true">
                            <span class="h-2.5 w-2.5 rounded-full bg-rose-400/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-amber-400/80"></span>
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-400/80"></span>
                        </div>
                    </div>

                    @if (!empty($project['image']) && file_exists(public_path($project['image'])))
                        <img src="{{ asset($project['image']) }}" alt="Screenshot of {{ $project['title'] }}"
                             loading="lazy" class="mt-5 h-48 w-full rounded-xl border border-rule object-cover shadow-sm">
                    @else
                        {{-- Stylized App Preview Block --}}
                        <div class="mt-5 rounded-2xl border border-rule/80 bg-sheet/90 p-4 shadow-sm">
                            <div class="flex items-center justify-between border-b border-rule pb-2.5">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full bg-cobalt"></span>
                                    <span class="text-xs font-bold text-ink">{{ $project['title'] }}</span>
                                </div>
                                <span class="rounded bg-won/10 px-2 py-0.5 text-[11px] font-semibold text-won">Active System</span>
                            </div>
                            <div class="mt-3 grid grid-cols-3 gap-2">
                                @foreach (array_slice($project['modules'], 0, 3) as $mod)
                                    <div class="rounded-lg bg-paper p-2.5">
                                        <div class="h-1.5 w-8 rounded-full bg-cobalt/40"></div>
                                        <p class="mt-1.5 line-clamp-2 text-[11px] font-medium leading-tight text-muted">{{ $mod }}</p>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Project Details --}}
                <div class="flex flex-1 flex-col justify-between p-6 sm:p-7">
                    <div>
                        <h3 class="font-display text-2xl font-bold tracking-tight text-ink">{{ $project['title'] }}</h3>
                        <p class="mt-2.5 text-[0.95rem] leading-relaxed text-muted">{{ $project['summary'] }}</p>

                        <ul class="mt-5 space-y-1.5 text-sm">
                            @foreach ($project['modules'] as $module)
                                <li class="flex items-center gap-2 text-ink/90">
                                    <span class="h-1.5 w-1.5 rounded-full bg-cobalt" aria-hidden="true"></span>
                                    <span>{{ $module }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <ul class="mt-6 flex flex-wrap gap-1.5 border-t border-rule pt-4" aria-label="Technologies used">
                        @foreach ($project['stack'] as $tech)
                            <li class="rounded-full bg-slate-900 px-3 py-1 text-xs font-semibold text-white dark:border dark:border-cobalt/30 dark:bg-cobalt/20 dark:text-sky-200">{{ $tech }}</li>
                        @endforeach
                    </ul>
                </div>
            </article>
        @endforeach
    </div>
</section>
