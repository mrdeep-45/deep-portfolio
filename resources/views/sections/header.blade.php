@php
    $links = [
        'Services' => '#services',
        'Skills'   => '#skills',
        'Work'     => '#work',
        'Process'  => '#process',
        'FAQ'      => '#faq',
        'Contact'  => '#contact',
    ];
    if ($testimonials->isNotEmpty()) {
        $links = array_slice($links, 0, 3, true) + ['Feedback' => '#feedback'] + array_slice($links, 3, null, true);
    }
@endphp

<header class="sticky top-0 z-40 border-b border-rule/80 bg-paper/85 backdrop-blur-md">
    <div class="mx-auto flex h-18 max-w-6xl items-center justify-between px-5">
        <a href="#top" class="flex items-center gap-2.5 font-display text-xl font-bold tracking-tight">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-ink text-sm font-bold text-white shadow-sm">DR</span>
            <span>{{ $p['name'] }}</span>
        </a>

        <nav class="hidden items-center gap-1 rounded-full border border-rule bg-sheet/80 px-2 py-1.5 text-[0.92rem] font-medium shadow-xs md:flex" aria-label="Main">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" class="rounded-full px-3.5 py-1.5 text-muted transition-colors hover:bg-paper hover:text-ink">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="hidden md:block">
            <a href="#contact" class="btn btn-primary !rounded-full !px-5 !py-2.5 shadow-sm">Start a project</a>
        </div>

        <button id="menu-toggle" type="button" class="rounded-lg border border-rule p-2 md:hidden"
                aria-expanded="false" aria-controls="mobile-menu" aria-label="Menu">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>
    </div>

    <nav id="mobile-menu" class="hidden border-t border-rule bg-paper md:hidden" aria-label="Mobile">
        <div class="mx-auto flex max-w-6xl flex-col px-5 py-3">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" class="py-3 font-medium">{{ $label }}</a>
            @endforeach
            <a href="#contact" class="btn btn-primary my-2">Start a project</a>
        </div>
    </nav>
</header>
