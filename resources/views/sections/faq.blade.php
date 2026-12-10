<section id="faq" class="border-t border-rule bg-sheet/70">
    <div class="mx-auto max-w-4xl px-5 py-16 lg:py-24">
        <div class="text-center">
            <span class="inline-block rounded-full bg-won/12 px-3 py-1 text-xs font-bold uppercase tracking-wider text-won">FAQ</span>
            <h2 class="section-title mt-3">Common questions</h2>
            <p class="mt-3 text-lg text-muted">Everything you need to know before we start building.</p>
        </div>

        @php
            $faqs = [
                [
                    'q' => 'Is the system built from scratch or from a template?',
                    'a' => 'Every CRM and ERP is written from scratch in Laravel around your exact workflow, roles, and reports—never cloned from a rigid template.',
                ],
                [
                    'q' => 'Do I get full ownership of the source code?',
                    'a' => 'Yes. Once the project is completed, you own 100% of the source code, database schema, and deployment setup with zero recurring license lock-in.',
                ],
                [
                    'q' => 'How long does a custom CRM or ERP take to build?',
                    'a' => 'A focused first module (like lead tracking or fee management) typically ships in 2–3 weeks. Larger multi-module systems are delivered in weekly milestones.',
                ],
                [
                    'q' => 'Will the system be secure, mobile-friendly, and scalable?',
                    'a' => 'Yes. All systems use Laravel authentication, role-based permissions, CSRF/SQL-injection protection, responsive UI for mobile/tablet use, and clean MySQL indexing.',
                ],
                [
                    'q' => 'Do you provide hosting setup and post-launch support?',
                    'a' => 'Yes. I handle deployment to your VPS or cloud server, SSL setup, and offer ongoing maintenance and feature updates as your business grows.',
                ],
            ];
        @endphp

        <div class="mt-10 space-y-3">
            @foreach ($faqs as $faq)
                <details class="group rounded-2xl border border-rule bg-sheet p-5 shadow-2xs transition-all open:shadow-md">
                    <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-display text-lg font-bold text-ink">
                        <span>{{ $faq['q'] }}</span>
                        <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-paper text-ink transition-transform group-open:rotate-45">+</span>
                    </summary>
                    <p class="mt-3 border-t border-rule pt-3 text-[0.95rem] leading-relaxed text-muted">
                        {{ $faq['a'] }}
                    </p>
                </details>
            @endforeach
        </div>
    </div>
</section>
