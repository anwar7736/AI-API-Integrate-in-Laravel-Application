<x-layouts.public title="Northstar Journal">
    <section class="mx-auto grid max-w-6xl gap-16 px-6 py-16 lg:grid-cols-[1.2fr,0.8fr] lg:items-end">
        <div>
            <p class="text-sm uppercase tracking-[0.35em] text-orange-300">Launch your writing</p>
            <h1 class="mt-5 text-5xl font-semibold tracking-tight text-white md:text-7xl">
                A full blog starting point, not just a starter screen.
            </h1>
            <p class="mt-6 max-w-2xl text-lg leading-8 text-stone-300">
                You were starting from a Laravel auth starter kit. Now the app has a real editorial homepage, seeded posts, article pages, and a dashboard that feels like the beginning of a publishing platform.
            </p>
            <div class="mt-8 flex flex-wrap gap-4">
                <a href="{{ route('posts.index') }}" class="rounded-full bg-orange-500 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-orange-500/30 transition hover:bg-orange-400">
                    Explore articles
                </a>
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-full border border-white/15 px-6 py-3 text-sm font-semibold text-stone-100 transition hover:border-orange-300 hover:text-white">
                        Open dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="rounded-full border border-white/15 px-6 py-3 text-sm font-semibold text-stone-100 transition hover:border-orange-300 hover:text-white">
                        Create account
                    </a>
                @endauth
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3 lg:grid-cols-1">
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
                <p class="text-sm text-stone-400">Published stories</p>
                <p class="mt-3 text-4xl font-semibold text-white">{{ $stats['posts'] }}</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
                <p class="text-sm text-stone-400">Topics covered</p>
                <p class="mt-3 text-4xl font-semibold text-white">{{ $stats['categories'] }}</p>
            </div>
            <div class="rounded-[2rem] border border-white/10 bg-white/5 p-6 backdrop-blur">
                <p class="text-sm text-stone-400">Contributors</p>
                <p class="mt-3 text-4xl font-semibold text-white">{{ $stats['authors'] }}</p>
            </div>
        </div>
    </section>

    @if ($featuredPost)
        <section class="mx-auto max-w-6xl px-6 pb-8">
            <div class="overflow-hidden rounded-[2rem] border border-white/10 bg-linear-to-br from-orange-500/20 via-white/8 to-white/5 p-8 lg:p-10">
                <div class="max-w-3xl">
                    <p class="text-sm uppercase tracking-[0.35em] text-orange-300">Featured story</p>
                    <h2 class="mt-4 text-3xl font-semibold text-white md:text-5xl">{{ $featuredPost->title }}</h2>
                    <p class="mt-5 text-lg leading-8 text-stone-200">{{ $featuredPost->excerpt }}</p>
                    <div class="mt-6 flex flex-wrap items-center gap-4 text-sm text-stone-300">
                        <span>{{ $featuredPost->author->name }}</span>
                        <span>{{ $featuredPost->published_at->format('F d, Y') }}</span>
                        <span>{{ $featuredPost->reading_time }} minute read</span>
                    </div>
                    <a href="{{ route('posts.show', $featuredPost) }}" class="mt-8 inline-flex rounded-full bg-white px-6 py-3 text-sm font-semibold text-stone-950 transition hover:bg-orange-100">
                        Read featured article
                    </a>
                </div>
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-6xl px-6 py-12">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-orange-300">Latest posts</p>
                <h2 class="mt-2 text-3xl font-semibold text-white md:text-4xl">Recent writing already wired into the site</h2>
            </div>
            <a href="{{ route('posts.index') }}" class="text-sm font-medium text-orange-300 hover:text-orange-200">Browse all posts</a>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($latestPosts as $post)
                <article class="group rounded-[2rem] border border-white/10 bg-white/5 p-6 transition hover:-translate-y-1 hover:border-orange-400/50 hover:bg-white/8">
                    <div class="flex items-center justify-between gap-4 text-xs uppercase tracking-[0.2em] text-stone-400">
                        <span>{{ $post->category }}</span>
                        <span>{{ $post->reading_time }} min read</span>
                    </div>
                    <h3 class="mt-5 text-2xl font-semibold text-white">
                        <a href="{{ route('posts.show', $post) }}" class="transition group-hover:text-orange-300">{{ $post->title }}</a>
                    </h3>
                    <p class="mt-4 text-sm leading-7 text-stone-300">{{ $post->excerpt }}</p>
                    <div class="mt-6 flex items-center justify-between gap-4 border-t border-white/10 pt-4 text-sm text-stone-400">
                        <span>{{ $post->author->name }}</span>
                        <span>{{ $post->published_at->format('M d, Y') }}</span>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</x-layouts.public>
