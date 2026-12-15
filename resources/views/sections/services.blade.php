<section id="services" class="mx-auto max-w-6xl px-5 py-16 lg:py-24">
    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
        <div class="max-w-2xl">
            <span class="inline-block rounded-full bg-cobalt/10 px-3 py-1 text-xs font-bold uppercase tracking-wider text-cobalt">Services</span>
            <h2 class="section-title mt-3">What I build for you</h2>
            <p class="mt-3 text-lg text-muted">Every system is written from scratch for your workflow, not cloned from a template.</p>
        </div>
    </div>

    @php
        $accents = [
            ['bg' => 'bg-cobalt/10', 'text' => 'text-cobalt', 'border' => 'hover:border-cobalt/40'],
            ['bg' => 'bg-signal/15', 'text' => 'text-amber-700', 'border' => 'hover:border-signal/50'],
            ['bg' => 'bg-won/12', 'text' => 'text-won', 'border' => 'hover:border-won/40'],
        ];
    @endphp

    <div class="mt-10 grid gap-6 md:grid-cols-6">
        @foreach ($p['services'] as $index => $service)
            @php
                $accent = $accents[$index % count($accents)];
                $span = $index < 3 ? 'md:col-span-2' : 'md:col-span-3';
            @endphp
            <article class="card-3d group flex flex-col justify-between rounded-3xl border border-rule bg-sheet p-7 shadow-xs transition-all duration-200 hover:shadow-xl {{ $accent['border'] }} {{ $span }}">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="flex h-12 w-12 items-center justify-center rounded-2xl {{ $accent['bg'] }} {{ $accent['text'] }} font-display text-lg font-bold">
                            0{{ $index + 1 }}
                        </span>
                        <span class="text-xs font-semibold uppercase tracking-wider text-muted">Custom Build</span>
                    </div>

                    <h3 class="mt-6 font-display text-2xl font-bold tracking-tight text-ink">{{ $service['title'] }}</h3>
                    <p class="mt-3 text-[0.95rem] leading-relaxed text-muted">{{ $service['summary'] }}</p>
                </div>

                <ul class="mt-6 space-y-2.5 border-t border-rule pt-5 text-sm">
                    @foreach ($service['deliverables'] as $item)
                        <li class="flex items-start gap-2.5">
                            <svg class="mt-0.5 h-4 w-4 shrink-0 {{ $accent['text'] }}" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd" />
                            </svg>
                            <span class="font-medium text-ink/90">{{ $item }}</span>
                        </li>
                    @endforeach
                </ul>
            </article>
        @endforeach
    </div>
</section>
