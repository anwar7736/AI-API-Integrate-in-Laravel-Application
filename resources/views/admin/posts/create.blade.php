<x-layouts.app>
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">
        <div>
            <p class="text-sm uppercase tracking-[0.3em] text-zinc-500 dark:text-zinc-400">New Article</p>
            <h1 class="mt-2 text-3xl font-semibold text-zinc-900 dark:text-white">Create a blog post</h1>
            <p class="mt-2 text-sm text-zinc-600 dark:text-zinc-300">Write the story, choose whether it is featured, and publish it when you are ready.</p>
        </div>

        <form method="POST" action="{{ route('admin.posts.store') }}">
            @csrf
            @include('admin.posts._form', ['submitLabel' => 'Create post'])
        </form>
    </div>
</x-layouts.app>
