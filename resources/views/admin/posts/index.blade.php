<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-zinc-500 dark:text-zinc-400">Post Manager</p>
                <h1 class="mt-2 text-3xl font-semibold text-zinc-900 dark:text-white">Manage your blog posts</h1>
                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Create drafts, publish articles, and keep your homepage content fresh.</p>
            </div>
            <a href="{{ route('admin.posts.create') }}" class="rounded-full bg-orange-500 px-5 py-3 text-sm font-medium text-white">
                New post
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900/40 dark:bg-emerald-950/30 dark:text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        <div class="overflow-hidden rounded-3xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-zinc-200 dark:divide-zinc-700">
                    <thead class="bg-zinc-50 dark:bg-zinc-800/60">
                        <tr class="text-left text-sm text-zinc-500 dark:text-zinc-400">
                            <th class="px-6 py-4 font-medium">Title</th>
                            <th class="px-6 py-4 font-medium">Category</th>
                            <th class="px-6 py-4 font-medium">Status</th>
                            <th class="px-6 py-4 font-medium">Updated</th>
                            <th class="px-6 py-4 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-200 dark:divide-zinc-700">
                        @forelse ($posts as $post)
                            <tr class="text-sm">
                                <td class="px-6 py-4">
                                    <div>
                                        <p class="font-medium text-zinc-900 dark:text-white">{{ $post->title }}</p>
                                        <p class="mt-1 text-xs text-zinc-500 dark:text-zinc-400">{{ $post->slug }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">{{ $post->category }}</td>
                                <td class="px-6 py-4">
                                    <span class="rounded-full px-3 py-1 text-xs {{ $post->published_at ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300' : 'bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-300' }}">
                                        {{ $post->published_at ? 'Published' : 'Draft' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-zinc-600 dark:text-zinc-300">{{ $post->updated_at->diffForHumans() }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-3">
                                        <a href="{{ route('admin.posts.edit', $post) }}" class="text-sm font-medium text-orange-600 hover:text-orange-500">Edit</a>
                                        @if ($post->published_at)
                                            <a href="{{ route('posts.show', $post) }}" class="text-sm font-medium text-zinc-600 hover:text-zinc-900 dark:text-zinc-300 dark:hover:text-white">View</a>
                                        @else
                                            <span class="text-sm text-zinc-400 dark:text-zinc-500">Draft only</span>
                                        @endif
                                        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" onsubmit="return confirm('Delete this post?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-500">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-zinc-500 dark:text-zinc-400">No posts yet. Create your first one to start publishing.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div>
            {{ $posts->links() }}
        </div>
    </div>
</x-layouts.app>
