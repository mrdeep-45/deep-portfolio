<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard | Deep Rana</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-paper text-ink">
    <header class="sticky top-0 z-30 border-b border-rule bg-sheet/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-5">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo.jpg') }}" alt="Deep Rana" class="h-8 w-8 rounded-lg object-cover">
                <span class="font-display text-lg font-bold">Portfolio Admin</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="{{ url('/') }}" class="text-sm font-medium text-muted hover:text-ink">View Site</a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="rounded-lg border border-rule px-3 py-1.5 text-sm font-semibold hover:bg-paper">Logout</button>
                </form>
            </div>
        </div>
    </header>

    <main class="mx-auto max-w-6xl space-y-8 px-5 py-8">
        @if (session('status'))
            <div class="rounded-xl border border-won/30 bg-won/10 px-4 py-3 text-sm font-semibold text-won">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl border border-rose-300 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                {{ $errors->first() }}
            </div>
        @endif

        {{-- Summary Stats --}}
        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-rule bg-sheet p-5 shadow-2xs">
                <p class="text-xs font-bold uppercase tracking-wider text-muted">Dynamic Projects</p>
                <p class="mt-1 font-display text-3xl font-bold">{{ $projects->count() }}</p>
            </div>
            <div class="rounded-2xl border border-rule bg-sheet p-5 shadow-2xs">
                <p class="text-xs font-bold uppercase tracking-wider text-muted">Blog Posts</p>
                <p class="mt-1 font-display text-3xl font-bold">{{ $posts->count() }}</p>
            </div>
            <div class="rounded-2xl border border-rule bg-sheet p-5 shadow-2xs">
                <p class="text-xs font-bold uppercase tracking-wider text-muted">Inquiries</p>
                <p class="mt-1 font-display text-3xl font-bold">{{ $inquiries->count() }}</p>
            </div>
        </div>

        {{-- Projects DataTable --}}
        <section class="rounded-3xl border border-rule bg-sheet p-6 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold">Projects</h2>
                    <p class="text-sm text-muted">Add, edit, or remove projects shown on your portfolio.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <input type="search" placeholder="Search projects..." data-table-search="projects-table"
                           class="rounded-xl border border-rule bg-paper px-3.5 py-2 text-sm focus:border-cobalt focus:outline-none">
                    <button type="button" onclick="openProjectModal()" class="btn btn-primary !rounded-xl !px-4 !py-2 text-sm">+ Add Project</button>
                </div>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table id="projects-table" class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-rule text-xs font-bold uppercase tracking-wider text-muted">
                            <th class="py-3 pr-4">Title</th>
                            <th class="py-3 pr-4">Industry</th>
                            <th class="py-3 pr-4">Stack</th>
                            <th class="py-3 pr-4">Summary</th>
                            <th class="py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        @forelse ($projects as $project)
                            <tr class="hover:bg-paper/60">
                                <td class="py-3.5 pr-4 font-semibold">{{ $project->title }}</td>
                                <td class="py-3.5 pr-4">
                                    <span class="rounded-full bg-cobalt/10 px-2.5 py-1 text-xs font-semibold text-cobalt">{{ $project->industry }}</span>
                                </td>
                                <td class="py-3.5 pr-4 text-xs text-muted">{{ implode(', ', $project->stack ?? []) }}</td>
                                <td class="py-3.5 pr-4 text-muted">{{ Str::limit($project->summary, 65) }}</td>
                                <td class="py-3.5 text-right whitespace-nowrap">
                                    <button type="button"
                                            onclick='openProjectModal(@json($project))'
                                            class="mr-3 text-xs font-bold text-cobalt hover:underline">Edit</button>
                                    <form method="POST" action="{{ route('admin.projects.delete', $project) }}" class="inline" onsubmit="return confirm('Delete this project?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-muted">No dynamic projects yet. Click "+ Add Project" to create one.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Blog Posts DataTable --}}
        <section class="rounded-3xl border border-rule bg-sheet p-6 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold">Blog Posts</h2>
                    <p class="text-sm text-muted">Write, edit, and publish articles to your blog section.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <input type="search" placeholder="Search posts..." data-table-search="posts-table"
                           class="rounded-xl border border-rule bg-paper px-3.5 py-2 text-sm focus:border-cobalt focus:outline-none">
                    <button type="button" onclick="openPostModal()" class="btn btn-primary !rounded-xl !px-4 !py-2 text-sm">+ Add Post</button>
                </div>
            </div>

            <div class="mt-5 overflow-x-auto">
                <table id="posts-table" class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-rule text-xs font-bold uppercase tracking-wider text-muted">
                            <th class="py-3 pr-4">Title</th>
                            <th class="py-3 pr-4">Excerpt</th>
                            <th class="py-3 pr-4">Published</th>
                            <th class="py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        @forelse ($posts as $post)
                            <tr class="hover:bg-paper/60">
                                <td class="py-3.5 pr-4 font-semibold">
                                    <a href="{{ route('blog.show', $post->slug) }}" target="_blank" class="text-cobalt hover:underline">{{ $post->title }}</a>
                                </td>
                                <td class="py-3.5 pr-4 text-muted">{{ Str::limit($post->excerpt, 75) }}</td>
                                <td class="py-3.5 pr-4 text-xs text-muted whitespace-nowrap">{{ $post->published_at?->format('M d, Y') ?? 'Draft' }}</td>
                                <td class="py-3.5 text-right whitespace-nowrap">
                                    <button type="button"
                                            onclick='openPostModal(@json($post))'
                                            class="mr-3 text-xs font-bold text-cobalt hover:underline">Edit</button>
                                    <form method="POST" action="{{ route('admin.posts.delete', $post) }}" class="inline" onsubmit="return confirm('Delete this blog post?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-muted">No blog posts yet. Click "+ Add Post" to publish one.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Inquiries DataTable --}}
        <section class="rounded-3xl border border-rule bg-sheet p-6 shadow-xs">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-display text-xl font-bold">Inquiries</h2>
                    <p class="text-sm text-muted">Leads submitted through your contact form.</p>
                </div>
                <input type="search" placeholder="Search inquiries..." data-table-search="inquiries-table"
                       class="rounded-xl border border-rule bg-paper px-3.5 py-2 text-sm focus:border-cobalt focus:outline-none">
            </div>

            <div class="mt-5 overflow-x-auto">
                <table id="inquiries-table" class="w-full border-collapse text-left text-sm">
                    <thead>
                        <tr class="border-b border-rule text-xs font-bold uppercase tracking-wider text-muted">
                            <th class="py-3 pr-4">Name &amp; Email</th>
                            <th class="py-3 pr-4">Type &amp; Budget</th>
                            <th class="py-3 pr-4">Message</th>
                            <th class="py-3 pr-4">Received</th>
                            <th class="py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-rule">
                        @forelse ($inquiries as $inq)
                            <tr class="hover:bg-paper/60">
                                <td class="py-3.5 pr-4">
                                    <p class="font-semibold">{{ $inq->name }}</p>
                                    <p class="text-xs text-muted">{{ $inq->email }}</p>
                                </td>
                                <td class="py-3.5 pr-4 text-xs">
                                    <span class="font-semibold">{{ $inq->project_type ?? 'Project' }}</span>
                                    <span class="block text-muted">{{ $inq->budget ?? 'N/A' }}</span>
                                </td>
                                <td class="py-3.5 pr-4 text-muted">{{ Str::limit($inq->message, 80) }}</td>
                                <td class="py-3.5 pr-4 text-xs text-muted whitespace-nowrap">{{ $inq->created_at->diffForHumans() }}</td>
                                <td class="py-3.5 text-right whitespace-nowrap">
                                    <form method="POST" action="{{ route('admin.inquiries.delete', $inq) }}" class="inline" onsubmit="return confirm('Delete this inquiry?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-xs font-bold text-rose-600 hover:underline">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-muted">No inquiries received yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    {{-- Project Add/Edit Modal --}}
    <div id="project-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
        <div class="w-full max-w-lg rounded-3xl border border-rule bg-sheet p-6 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 id="project-modal-title" class="font-display text-xl font-bold">Add Project</h3>
                <button type="button" onclick="closeModal('project-modal')" class="text-xl text-muted hover:text-ink">&times;</button>
            </div>
            <form id="project-form" method="POST" action="{{ route('admin.projects.store') }}" class="mt-4 space-y-3.5">
                @csrf
                <input type="hidden" name="_method" id="project-method" value="POST">
                <div class="grid gap-3 sm:grid-cols-2">
                    <input type="text" name="title" id="proj-title" placeholder="Project title" required class="field">
                    <input type="text" name="industry" id="proj-industry" placeholder="Industry (e.g. Fitness)" required class="field">
                </div>
                <textarea name="summary" id="proj-summary" rows="3" placeholder="Short summary of what it solves..." required class="field"></textarea>
                <input type="text" name="modules" id="proj-modules" placeholder="Modules (comma-separated)" required class="field">
                <input type="text" name="stack" id="proj-stack" placeholder="Tech stack (comma-separated)" required class="field">
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('project-modal')" class="rounded-xl border border-rule px-4 py-2 text-sm font-semibold">Cancel</button>
                    <button type="submit" id="project-submit-btn" class="btn btn-primary !rounded-xl !py-2">Save Project</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Post Add/Edit Modal --}}
    <div id="post-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/60 p-4 backdrop-blur-xs">
        <div class="w-full max-w-lg rounded-3xl border border-rule bg-sheet p-6 shadow-2xl">
            <div class="flex items-center justify-between">
                <h3 id="post-modal-title" class="font-display text-xl font-bold">Publish Blog Post</h3>
                <button type="button" onclick="closeModal('post-modal')" class="text-xl text-muted hover:text-ink">&times;</button>
            </div>
            <form id="post-form" method="POST" action="{{ route('admin.posts.store') }}" class="mt-4 space-y-3.5">
                @csrf
                <input type="hidden" name="_method" id="post-method" value="POST">
                <input type="text" name="title" id="post-title" placeholder="Post title" required class="field">
                <textarea name="excerpt" id="post-excerpt" rows="2" placeholder="Short excerpt for the home page..." required class="field"></textarea>
                <textarea name="body" id="post-body" rows="5" placeholder="Full article content..." required class="field"></textarea>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" onclick="closeModal('post-modal')" class="rounded-xl border border-rule px-4 py-2 text-sm font-semibold">Cancel</button>
                    <button type="submit" id="post-submit-btn" class="btn btn-primary !rounded-xl !py-2">Save Post</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openProjectModal(project = null) {
            const modal = document.getElementById('project-modal');
            const form = document.getElementById('project-form');
            const method = document.getElementById('project-method');
            const titleEl = document.getElementById('project-modal-title');

            if (project) {
                titleEl.textContent = 'Edit Project';
                form.action = `/admin/projects/${project.id}`;
                method.value = 'PUT';
                document.getElementById('proj-title').value = project.title || '';
                document.getElementById('proj-industry').value = project.industry || '';
                document.getElementById('proj-summary').value = project.summary || '';
                document.getElementById('proj-modules').value = (project.modules || []).join(', ');
                document.getElementById('proj-stack').value = (project.stack || []).join(', ');
            } else {
                titleEl.textContent = 'Add Project';
                form.action = "{{ route('admin.projects.store') }}";
                method.value = 'POST';
                form.reset();
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function openPostModal(post = null) {
            const modal = document.getElementById('post-modal');
            const form = document.getElementById('post-form');
            const method = document.getElementById('post-method');
            const titleEl = document.getElementById('post-modal-title');

            if (post) {
                titleEl.textContent = 'Edit Blog Post';
                form.action = `/admin/posts/${post.id}`;
                method.value = 'PUT';
                document.getElementById('post-title').value = post.title || '';
                document.getElementById('post-excerpt').value = post.excerpt || '';
                document.getElementById('post-body').value = post.body || '';
            } else {
                titleEl.textContent = 'Publish Blog Post';
                form.action = "{{ route('admin.posts.store') }}";
                method.value = 'POST';
                form.reset();
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Live DataTable search filter
        document.querySelectorAll('[data-table-search]').forEach((input) => {
            input.addEventListener('input', () => {
                const table = document.getElementById(input.dataset.tableSearch);
                const query = input.value.toLowerCase();
                table.querySelectorAll('tbody tr').forEach((row) => {
                    row.style.display = row.textContent.toLowerCase().includes(query) ? '' : 'none';
                });
            });
        });
    </script>
</body>
</html>
