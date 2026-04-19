<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-zinc-500 dark:text-zinc-400">Edit Article</p>
                <h1 class="mt-2 text-3xl font-semibold text-zinc-900 dark:text-white">{{ $post->title }}</h1>
                <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Adjust the content, slug, and publishing settings for this post.</p>
            </div>
            <a href="{{ route('posts.show', $post) }}" class="rounded-full border border-zinc-300 px-5 py-3 text-sm font-medium text-zinc-700 dark:border-zinc-600 dark:text-zinc-200">
                View post
            </a>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700 dark:border-emerald-900/40 dark:bg-emerald-950/30 dark:text-emerald-300">
                {{ session('status') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.posts.update', $post) }}">
            @csrf
            @method('PUT')
            @include('admin.posts._form', ['submitLabel' => 'Save changes'])
        </form>
    </div>
</x-layouts.app>
