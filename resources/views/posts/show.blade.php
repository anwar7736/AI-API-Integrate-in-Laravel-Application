<x-layouts.public :title="$post->title.' | Northstar Journal'">
    <section class="mx-auto max-w-4xl px-6 py-16">
        <div class="max-w-3xl">
            <p class="text-sm uppercase tracking-[0.3em] text-orange-300">{{ $post->category }}</p>
            <h1 class="mt-4 text-4xl font-semibold tracking-tight text-white md:text-6xl">{{ $post->title }}</h1>
            <p class="mt-6 text-lg leading-8 text-stone-300">{{ $post->excerpt }}</p>
            <div class="mt-8 flex flex-wrap items-center gap-4 text-sm text-stone-400">
                <span>By {{ $post->author->name }}</span>
                <span>{{ $post->published_at->format('F d, Y') }}</span>
                <span>{{ $post->reading_time }} minute read</span>
            </div>
        </div>

        <article class="prose prose-invert prose-stone mt-12 max-w-none prose-headings:text-white prose-p:text-stone-200 prose-a:text-orange-300">
            @foreach (preg_split("/\n{2,}/", trim($post->content)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
        </article>
    </section>

    @if ($relatedPosts->isNotEmpty())
        <section class="mx-auto max-w-6xl px-6 pb-16">
            <div class="flex items-center justify-between gap-4">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-orange-300">More in {{ $post->category }}</p>
                    <h2 class="mt-2 text-3xl font-semibold text-white">Keep reading</h2>
                </div>
                <a href="{{ route('posts.index') }}" class="text-sm font-medium text-orange-300 hover:text-orange-200">See all articles</a>
            </div>

            <div class="mt-8 grid gap-6 md:grid-cols-3">
                @foreach ($relatedPosts as $relatedPost)
                    <article class="rounded-[2rem] border border-white/10 bg-white/5 p-6">
                        <p class="text-xs uppercase tracking-[0.2em] text-stone-400">{{ $relatedPost->published_at->format('M d, Y') }}</p>
                        <h3 class="mt-4 text-xl font-semibold text-white">
                            <a href="{{ route('posts.show', $relatedPost) }}" class="hover:text-orange-300">{{ $relatedPost->title }}</a>
                        </h3>
                        <p class="mt-3 text-sm leading-7 text-stone-300">{{ $relatedPost->excerpt }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif
</x-layouts.public>
