<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <div class="space-y-2">
            <p class="text-sm uppercase tracking-[0.3em] text-zinc-500 dark:text-zinc-400">Editorial Desk</p>
            <h1 class="text-3xl font-semibold text-zinc-900 dark:text-white">Your blog control room</h1>
            <p class="max-w-2xl text-sm text-zinc-600 dark:text-zinc-300">
                Track what is live, what is still a draft, and jump back to the public site whenever you want to review the reader experience.
            </p>
        </div>

        <div class="grid gap-4 md:grid-cols-3">
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Published posts</p>
                <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">{{ $stats['published'] }}</p>
            </div>
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Draft posts</p>
                <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">{{ $stats['drafts'] }}</p>
            </div>
            <div class="rounded-2xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <p class="text-sm text-zinc-500 dark:text-zinc-400">Featured stories</p>
                <p class="mt-3 text-3xl font-semibold text-zinc-900 dark:text-white">{{ $stats['featured'] }}</p>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.5fr,0.9fr]">
            <div class="rounded-2xl border border-zinc-200 bg-white p-6 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Recent post activity</h2>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">Latest updates across your seeded content.</p>
                    </div>
                    <a href="{{ route('admin.posts.index') }}" class="text-sm font-medium text-orange-600 hover:text-orange-500">
                        Manage posts
                    </a>
                </div>

                <div class="mt-6 space-y-4">
                    @forelse ($recentPosts as $post)
                        <div class="rounded-2xl border border-zinc-200 p-4 dark:border-zinc-700">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-xs uppercase tracking-[0.2em] text-zinc-400">{{ $post->category }}</p>
                                    <h3 class="mt-1 text-base font-semibold text-zinc-900 dark:text-white">{{ $post->title }}</h3>
                                </div>
                                <span class="rounded-full bg-zinc-100 px-3 py-1 text-xs text-zinc-600 dark:bg-zinc-800 dark:text-zinc-300">
                                    {{ $post->published_at ? 'Published' : 'Draft' }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-zinc-500 dark:text-zinc-400">No posts yet.</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-zinc-200 bg-linear-to-br from-orange-100 via-white to-amber-50 p-6 shadow-sm dark:border-zinc-700 dark:from-orange-500/10 dark:via-zinc-900 dark:to-zinc-900">
                <p class="text-sm uppercase tracking-[0.2em] text-orange-700 dark:text-orange-300">Next steps</p>
                <h2 class="mt-3 text-2xl font-semibold text-zinc-900 dark:text-white">Make this blog yours</h2>
                <div class="mt-4 space-y-3 text-sm text-zinc-600 dark:text-zinc-300">
                    <p>Update the seeded posts with your own writing, categories, and author accounts.</p>
                    <p>Add create and edit screens once you are ready for a lightweight admin workflow.</p>
                    <p>Swap the starter branding and copy so the public site matches your voice.</p>
                </div>
                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="{{ route('admin.posts.create') }}" class="rounded-full bg-orange-500 px-4 py-2 text-sm font-medium text-white">
                        New post
                    </a>
                    <a href="{{ route('home') }}" class="rounded-full bg-zinc-900 px-4 py-2 text-sm font-medium text-white dark:bg-white dark:text-zinc-900">
                        Open homepage
                    </a>
                    <a href="{{ route('posts.index') }}" class="rounded-full border border-zinc-300 px-4 py-2 text-sm font-medium text-zinc-700 dark:border-zinc-600 dark:text-zinc-200">
                        Browse posts
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
