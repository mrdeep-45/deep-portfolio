<section id="top" class="relative overflow-hidden bg-gradient-to-br from-amber-50/70 via-paper to-indigo-50/50 dark:from-amber-950/20 dark:via-paper dark:to-indigo-950/30">
    {{-- Aesthetic dot-grid + animated ambient blobs --}}
    <div class="sheet-grid pointer-events-none absolute inset-0" aria-hidden="true"></div>
    <div class="animate-blob pointer-events-none absolute -left-24 -top-24 h-96 w-96 rounded-full bg-signal/25 blur-3xl" aria-hidden="true"></div>
    <div class="animate-blob pointer-events-none absolute -right-24 top-12 h-[28rem] w-[28rem] rounded-full bg-cobalt/15 blur-3xl" style="animation-delay: -3s;" aria-hidden="true"></div>

    <div class="relative mx-auto grid max-w-6xl items-center gap-12 px-5 pb-14 pt-12 lg:grid-cols-12 lg:pb-20 lg:pt-20">

        {{-- Left: Introduction --}}
        <div class="lg:col-span-6">
            <p class="inline-flex items-center gap-2 rounded-full border border-amber-300/60 bg-amber-100/80 px-4 py-1.5 text-sm font-semibold text-amber-950 shadow-xs">
                <span>👋</span>
                <span>Hello! I'm {{ $p['name'] }} · {{ $p['contact']['availability'] }}</span>
            </p>

            <h1 class="mt-6 font-display text-[2.6rem] font-extrabold leading-[1.06] tracking-tight text-balance text-ink sm:text-[3.6rem]">
                {{ $p['tagline'] }}
            </h1>

            <p class="mt-5 max-w-xl text-lg leading-relaxed text-muted">
                {{ $p['intro'] }}
            </p>

            <div class="mt-8 flex flex-wrap items-center gap-3.5">
                <a href="#work" class="btn btn-primary !rounded-full !bg-signal !text-ink hover:!bg-amber-400 !px-7 shadow-lg shadow-signal/25">
                    See my work
                </a>
                <a href="#contact" class="btn btn-quiet !rounded-full !px-7 bg-sheet shadow-xs">
                    Contact Me
                </a>
            </div>

            {{-- Quick capability pills --}}
            <div class="mt-9 flex flex-wrap items-center gap-2 text-xs font-bold uppercase tracking-wider text-muted">
                <span class="rounded-full bg-sheet px-3 py-1.5 border border-rule shadow-2xs">Laravel 12</span>
                <span class="rounded-full bg-sheet px-3 py-1.5 border border-rule shadow-2xs">Custom CRM</span>
                <span class="rounded-full bg-sheet px-3 py-1.5 border border-rule shadow-2xs">ERP Systems</span>
                <span class="rounded-full bg-sheet px-3 py-1.5 border border-rule shadow-2xs">REST APIs</span>
            </div>
        </div>

        {{-- Right: Bold 3D-Styled Interactive Tilt Hero Visual + Floating Z-Depth Badges --}}
        <div class="relative lg:col-span-6" aria-hidden="true" style="perspective: 1000px;">
            <div id="hero-tilt-card" class="relative mx-auto flex max-w-lg items-center justify-center py-6 transition-transform duration-200 ease-out" style="transform-style: preserve-3d;">

                {{-- Large Vibrant Organic Yellow Circle/Blob --}}
                <div class="animate-blob absolute h-80 w-80 rounded-full bg-gradient-to-br from-amber-300 via-signal to-amber-500 shadow-2xl shadow-signal/30 sm:h-96 sm:w-96" style="transform: translateZ(10px);"></div>

                {{-- Floating Badge 1: Top Left (Z-depth 45px) --}}
                <div class="animate-float absolute left-0 top-8 z-20 flex items-center gap-2 rounded-2xl border border-white/60 bg-sheet/95 px-4 py-2 text-xs font-extrabold tracking-wide text-ink shadow-xl backdrop-blur sm:-left-4" style="transform: translateZ(45px);">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-amber-100 text-amber-600">⚡</span>
                    <span>TECH &amp; LARAVEL</span>
                </div>

                {{-- Floating Badge 2: Right (Z-depth 55px) --}}
                <div class="animate-float-delayed absolute right-0 top-24 z-20 flex items-center gap-2 rounded-2xl border border-white/60 bg-sheet/95 px-4 py-2 text-xs font-extrabold tracking-wide text-ink shadow-xl backdrop-blur sm:-right-4" style="transform: translateZ(55px);">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-cobalt/15 text-cobalt">🎨</span>
                    <span>CRM &amp; DESIGN</span>
                </div>

                {{-- Floating Badge 3: Bottom Left (Z-depth 35px) --}}
                <div class="animate-float absolute bottom-6 left-2 z-20 flex items-center gap-2.5 rounded-2xl border border-white/60 bg-sheet/95 px-4 py-2.5 shadow-xl backdrop-blur sm:left-0" style="animation-delay: -1.5s; transform: translateZ(35px);">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-won/15 text-won">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </span>
                    <div>
                        <p class="font-display text-xs font-bold text-ink">9+ Systems Live</p>
                        <p class="text-[11px] font-medium text-won">100% Custom Built</p>
                    </div>
                </div>

                {{-- 3D Orbiting Rings --}}
                <div class="pointer-events-none absolute h-[22rem] w-[22rem] rounded-full border-2 border-dashed border-cobalt/35 sm:h-[26rem] sm:w-[26rem]"
                     style="transform: translateZ(15px) rotateX(70deg) rotateZ(12deg); animation: spin 22s linear infinite;"></div>
                <div class="pointer-events-none absolute h-[18rem] w-[18rem] rounded-full border border-white/50 sm:h-[21rem] sm:w-[21rem]"
                     style="transform: translateZ(20px) rotateX(70deg) rotateZ(-20deg); animation: spin 16s linear infinite reverse;"></div>

                {{-- True 6-Sided Interactive 3D Rotating Cube --}}
                <div class="cube-scene relative z-10 flex h-72 w-72 items-center justify-center sm:h-80 sm:w-80" style="transform: translateZ(40px);">
                    <div class="cube-3d">
                        <div class="cube-face cube-front bg-slate-900/90 text-white">
                            <span class="text-3xl">⚡</span>
                            <span class="mt-2 font-display text-lg font-extrabold tracking-wide">LARAVEL</span>
                            <span class="text-[11px] font-semibold text-amber-400">Custom Systems</span>
                        </div>
                        <div class="cube-face cube-back bg-cobalt/90 text-white">
                            <span class="text-3xl">🧩</span>
                            <span class="mt-2 font-display text-lg font-extrabold tracking-wide">CRM</span>
                            <span class="text-[11px] font-semibold text-amber-200">Leads &amp; Sales</span>
                        </div>
                        <div class="cube-face cube-right bg-emerald-700/90 text-white">
                            <span class="text-3xl">📊</span>
                            <span class="mt-2 font-display text-lg font-extrabold tracking-wide">ERP</span>
                            <span class="text-[11px] font-semibold text-emerald-200">Billing &amp; Stock</span>
                        </div>
                        <div class="cube-face cube-left bg-amber-500/95 text-slate-950">
                            <span class="text-3xl">🔌</span>
                            <span class="mt-2 font-display text-lg font-extrabold tracking-wide">REST API</span>
                            <span class="text-[11px] font-bold text-slate-800">Integrations</span>
                        </div>
                        <div class="cube-face cube-top bg-indigo-600/90 text-white">
                            <span class="text-3xl">🗄️</span>
                            <span class="mt-2 font-display text-lg font-extrabold tracking-wide">MySQL</span>
                            <span class="text-[11px] font-semibold text-indigo-200">Clean Schema</span>
                        </div>
                        <div class="cube-face cube-bottom bg-slate-800/90 text-white">
                            <span class="text-3xl">🚀</span>
                            <span class="mt-2 font-display text-lg font-extrabold tracking-wide">DEPLOY</span>
                            <span class="text-[11px] font-semibold text-emerald-300">Fast &amp; Secure</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Stats Bento Strip --}}
    <div class="relative mx-auto max-w-6xl px-5 pb-10">
        <dl class="grid gap-4 sm:grid-cols-3">
            @foreach ($p['stats'] as $stat)
                <div class="card-3d rounded-3xl border border-rule bg-sheet/95 p-6 shadow-sm backdrop-blur">
                    <dt class="text-sm font-semibold text-muted">{{ $stat['label'] }}</dt>
                    <dd class="mt-1.5 font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl" data-count-target="{{ $stat['value'] }}">{{ $stat['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
