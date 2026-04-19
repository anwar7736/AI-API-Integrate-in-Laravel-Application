<x-layouts.public title="All Articles | Northstar Journal">
    <section class="mx-auto max-w-6xl px-6 py-16">
        <div class="max-w-3xl">
            <p class="text-sm uppercase tracking-[0.3em] text-orange-300">Archive</p>
            <h1 class="mt-4 text-4xl font-semibold tracking-tight text-white md:text-5xl">Fresh writing for your blog readers.</h1>
            <p class="mt-4 text-lg leading-8 text-stone-300">
                This page gives you a real article archive with seeded content, categories, authors, and pagination so your blog already feels alive.
            </p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($posts as $post)
                <article class="group rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur transition hover:-translate-y-1 hover:border-orange-400/50 hover:bg-white/8">
                    <div class="flex items-center justify-between gap-4 text-xs uppercase tracking-[0.2em] text-stone-400">
                        <span>{{ $post->category }}</span>
                        <span>{{ $post->reading_time }} min read</span>
                    </div>
                    <h2 class="mt-5 text-2xl font-semibold text-white">
                        <a href="{{ route('posts.show', $post) }}" class="transition group-hover:text-orange-300">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-4 text-sm leading-7 text-stone-300">{{ $post->excerpt }}</p>
                    <div class="mt-6 flex items-center justify-between gap-4 border-t border-white/10 pt-4 text-sm text-stone-400">
                        <span>{{ $post->author->name }}</span>
                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-10">
            {{ $posts->links() }}
        </div>
    </section>
</x-layouts.public>
