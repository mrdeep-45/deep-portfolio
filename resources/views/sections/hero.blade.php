<section id="top" class="relative overflow-hidden bg-gradient-to-br from-amber-50/70 via-paper to-indigo-50/50">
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

        {{-- Right: Bold 3D-Styled Hero Visual + Floating Motion Badges --}}
        <div class="relative lg:col-span-6" aria-hidden="true">
            <div class="relative mx-auto flex max-w-lg items-center justify-center py-6">

                {{-- Large Vibrant Organic Yellow Circle/Blob (inspired by reference) --}}
                <div class="animate-blob absolute h-80 w-80 rounded-full bg-gradient-to-br from-amber-300 via-signal to-amber-500 shadow-2xl shadow-signal/30 sm:h-96 sm:w-96"></div>

                {{-- Floating Badge 1: Top Left --}}
                <div class="animate-float absolute left-0 top-8 z-20 flex items-center gap-2 rounded-2xl border border-white/60 bg-sheet/95 px-4 py-2 text-xs font-extrabold tracking-wide text-ink shadow-xl backdrop-blur sm:-left-4">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-amber-100 text-amber-600">⚡</span>
                    <span>TECH &amp; LARAVEL</span>
                </div>

                {{-- Floating Badge 2: Right --}}
                <div class="animate-float-delayed absolute right-0 top-24 z-20 flex items-center gap-2 rounded-2xl border border-white/60 bg-sheet/95 px-4 py-2 text-xs font-extrabold tracking-wide text-ink shadow-xl backdrop-blur sm:-right-4">
                    <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-cobalt/15 text-cobalt">🎨</span>
                    <span>CRM &amp; DESIGN</span>
                </div>

                {{-- Floating Badge 3: Bottom Left --}}
                <div class="animate-float absolute bottom-6 left-2 z-20 flex items-center gap-2.5 rounded-2xl border border-white/60 bg-sheet/95 px-4 py-2.5 shadow-xl backdrop-blur sm:left-0" style="animation-delay: -1.5s;">
                    <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-won/15 text-won">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
                    </span>
                    <div>
                        <p class="font-display text-xs font-bold text-ink">9+ Systems Live</p>
                        <p class="text-[11px] font-medium text-won">100% Custom Built</p>
                    </div>
                </div>

                {{-- 3D Isometric Developer / Workspace Illustration --}}
                <svg viewBox="0 0 420 360" class="relative z-10 w-full max-w-[390px] drop-shadow-[0_28px_35px_rgba(18,24,38,0.28)]" fill="none" xmlns="http://www.w3.org/2000/svg">
                    {{-- 3D Floating Isometric Cubes --}}
                    <g class="animate-float">
                        <path d="M72 95L96 81L120 95L96 109L72 95Z" fill="#60A5FA"/>
                        <path d="M72 95L96 109V135L72 121V95Z" fill="#3B82F6"/>
                        <path d="M120 95L96 109V135L120 121V95Z" fill="#1D4ED8"/>
                    </g>

                    <g class="animate-float-delayed">
                        <path d="M312 225L334 212L356 225L334 238L312 225Z" fill="#34D399"/>
                        <path d="M312 225L334 238V262L312 249V225Z" fill="#10B981"/>
                        <path d="M356 225L334 238V262L356 249V225Z" fill="#059669"/>
                    </g>

                    {{-- 3D Tilted Laptop / Workstation Base --}}
                    <rect x="85" y="92" width="250" height="170" rx="22" fill="#0F172A" stroke="#334155" stroke-width="3"/>
                    <rect x="97" y="104" width="226" height="146" rx="14" fill="#1E293B"/>

                    {{-- Screen Top Bar --}}
                    <circle cx="115" cy="120" r="4.5" fill="#F43F5E"/>
                    <circle cx="130" cy="120" r="4.5" fill="#FBBF24"/>
                    <circle cx="145" cy="120" r="4.5" fill="#10B981"/>

                    {{-- 3D Pop-out Dashboard Cards --}}
                    <rect x="112" y="138" width="92" height="96" rx="12" fill="#0F172A"/>
                    <rect x="124" y="152" width="44" height="7" rx="3.5" fill="#3B5BFF"/>
                    <rect x="124" y="168" width="66" height="6" rx="3" fill="#475569"/>
                    <rect x="124" y="182" width="54" height="6" rx="3" fill="#475569"/>
                    <rect x="124" y="204" width="66" height="18" rx="6" fill="#10B981" fill-opacity="0.2"/>
                    <rect x="132" y="210" width="38" height="6" rx="3" fill="#10B981"/>

                    {{-- Right Chart Panel --}}
                    <rect x="214" y="138" width="94" height="96" rx="12" fill="#0F172A"/>
                    <rect x="226" y="152" width="48" height="7" rx="3.5" fill="#F59E0B"/>
                    {{-- 3D Bars --}}
                    <rect x="228" y="192" width="14" height="28" rx="4" fill="#3B5BFF"/>
                    <rect x="248" y="178" width="14" height="42" rx="4" fill="#60A5FA"/>
                    <rect x="268" y="168" width="14" height="52" rx="4" fill="#10B981"/>
                    <rect x="288" y="184" width="14" height="36" rx="4" fill="#F59E0B"/>

                    {{-- Laptop Keyboard / 3D Stand --}}
                    <path d="M65 266H355L335 288H85L65 266Z" fill="#334155"/>
                    <rect x="175" y="270" width="70" height="5" rx="2.5" fill="#64748B"/>
                </svg>
            </div>
        </div>
    </div>

    {{-- Stats Bento Strip --}}
    <div class="relative mx-auto max-w-6xl px-5 pb-10">
        <dl class="grid gap-4 sm:grid-cols-3">
            @foreach ($p['stats'] as $stat)
                <div class="card-3d rounded-3xl border border-rule bg-sheet/95 p-6 shadow-sm backdrop-blur">
                    <dt class="text-sm font-semibold text-muted">{{ $stat['label'] }}</dt>
                    <dd class="mt-1.5 font-display text-3xl font-extrabold tracking-tight text-ink sm:text-4xl">{{ $stat['value'] }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>
