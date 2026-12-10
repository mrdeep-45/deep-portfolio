@php $c = $p['contact']; @endphp

<section id="contact" class="mx-auto max-w-6xl px-5 py-20 lg:py-28">
    <div class="grid gap-12 lg:grid-cols-12">

        {{-- Contact details --}}
        <div class="lg:col-span-5">
            <h2 class="section-title">Tell me what you need to run better</h2>
            <p class="mt-4 text-lg text-muted">
                Describe your business and the problem you want solved. I will reply within one working day with questions or a rough plan.
            </p>

            <dl class="mt-10 space-y-5">
                <div>
                    <dt class="text-sm font-medium text-muted">Email</dt>
                    <dd><a class="text-lg font-semibold underline decoration-cobalt decoration-2 underline-offset-4 hover:text-cobalt" href="mailto:{{ $c['email'] }}">{{ $c['email'] }}</a></dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-muted">Phone and WhatsApp</dt>
                    <dd class="flex flex-wrap items-center gap-x-4 gap-y-1">
                        <a class="text-lg font-semibold hover:text-cobalt" href="tel:+{{ $c['whatsapp'] }}">{{ $c['phone'] }}</a>
                        <a class="font-medium text-won underline underline-offset-4" href="https://wa.me/{{ $c['whatsapp'] }}?text={{ rawurlencode('Hi Deep, I would like to discuss a project.') }}" target="_blank" rel="noopener">Message on WhatsApp</a>
                    </dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-muted">Location</dt>
                    <dd class="text-lg font-semibold">{{ $c['location'] }}</dd>
                </div>
                <div>
                    <dt class="text-sm font-medium text-muted">Elsewhere</dt>
                    <dd class="flex gap-5 font-semibold">
                        @if ($c['linkedin'])
                            <a class="underline decoration-rule decoration-2 underline-offset-4 hover:decoration-cobalt" href="{{ $c['linkedin'] }}" target="_blank" rel="noopener">LinkedIn</a>
                        @endif
                        @if ($c['github'])
                            <a class="underline decoration-rule decoration-2 underline-offset-4 hover:decoration-cobalt" href="{{ $c['github'] }}" target="_blank" rel="noopener">GitHub</a>
                        @endif
                    </dd>
                </div>
            </dl>
        </div>

        {{-- Form --}}
        <div class="lg:col-span-7">
            <div class="rounded-2xl border border-rule bg-sheet p-6 shadow-[0_20px_50px_-25px_rgba(15,27,51,.25)] sm:p-8">

                @if (session('success'))
                    <div role="status" class="mb-6 rounded-lg border border-won bg-won/10 px-4 py-3 font-medium text-won">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-6 rounded-lg border border-red-300 bg-red-50 px-4 py-3 text-red-800">
                        Please fix the highlighted fields and send again.
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="grid gap-5 sm:grid-cols-2" novalidate>
                    @csrf

                    {{-- Honeypot: hidden from people, tempting for bots --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Leave this empty</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <label for="name" class="mb-1.5 block font-medium">Your name</label>
                        <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="field" @error('name') aria-invalid="true" @enderror>
                        @error('name') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block font-medium">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="field" @error('email') aria-invalid="true" @enderror>
                        @error('email') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block font-medium">Phone (optional)</label>
                        <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" autocomplete="tel" class="field">
                        @error('phone') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="project_type" class="mb-1.5 block font-medium">What do you need?</label>
                        <select id="project_type" name="project_type" class="field">
                            <option value="">Choose one</option>
                            @foreach ($p['form']['project_types'] as $type)
                                <option value="{{ $type }}" @selected(old('project_type') === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                        @error('project_type') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="budget" class="mb-1.5 block font-medium">Budget range</label>
                        <select id="budget" name="budget" class="field">
                            <option value="">Choose one</option>
                            @foreach ($p['form']['budgets'] as $budget)
                                <option value="{{ $budget }}" @selected(old('budget') === $budget)>{{ $budget }}</option>
                            @endforeach
                        </select>
                        @error('budget') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="message" class="mb-1.5 block font-medium">About your project</label>
                        <textarea id="message" name="message" rows="5" required class="field" placeholder="What does your business do, and what should the software handle?" @error('message') aria-invalid="true" @enderror>{{ old('message') }}</textarea>
                        @error('message') <p class="mt-1 text-sm text-red-700">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2">
                        <button type="submit" class="btn btn-primary w-full sm:w-auto">Send enquiry</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
