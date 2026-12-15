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
            <img src="{{ asset('images/logo.jpg') }}" alt="{{ $p['name'] }} logo" class="h-10 w-10 rounded-xl object-cover shadow-sm">
            <span>{{ $p['name'] }}</span>
        </a>

        <nav class="hidden items-center gap-1 rounded-full border border-rule bg-sheet/80 px-2 py-1.5 text-[0.92rem] font-medium shadow-xs md:flex" aria-label="Main">
            @foreach ($links as $label => $href)
                <a href="{{ $href }}" class="rounded-full px-3.5 py-1.5 text-muted transition-colors hover:bg-paper hover:text-ink">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="hidden items-center gap-2.5 md:flex">
            <button id="theme-toggle" type="button" aria-label="Toggle night mode"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-rule bg-sheet text-ink shadow-xs transition-colors hover:bg-paper">
                <svg class="hidden h-4.5 w-4.5 dark:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                <svg class="block h-4.5 w-4.5 dark:hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
            </button>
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
