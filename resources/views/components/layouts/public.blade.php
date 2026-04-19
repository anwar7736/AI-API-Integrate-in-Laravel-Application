<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head', ['title' => $title ?? 'Northstar Journal'])
    </head>
    <body class="min-h-screen bg-stone-950 text-stone-100">
        <div class="absolute inset-x-0 top-0 -z-10 h-[32rem] bg-[radial-gradient(circle_at_top,_rgba(251,146,60,0.35),_transparent_55%)]"></div>

        <header class="border-b border-white/10 bg-stone-950/80 backdrop-blur">
            <div class="mx-auto flex max-w-6xl items-center justify-between gap-6 px-6 py-5">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <div class="flex size-10 items-center justify-center rounded-2xl bg-orange-500 text-lg font-semibold text-white shadow-lg shadow-orange-500/20">N</div>
                    <div>
                        <p class="text-sm uppercase tracking-[0.35em] text-orange-300">Northstar</p>
                        <p class="text-sm text-stone-300">Stories on building thoughtful digital work.</p>
                    </div>
                </a>

                <nav class="flex items-center gap-5 text-sm text-stone-300">
                    <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                    <a href="{{ route('posts.index') }}" class="transition hover:text-white">Articles</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:border-orange-400 hover:text-white">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full border border-white/10 px-4 py-2 transition hover:border-orange-400 hover:text-white">Sign in</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main>
            {{ $slot }}
        </main>

        <footer class="border-t border-white/10 py-8">
            <div class="mx-auto flex max-w-6xl flex-col gap-3 px-6 text-sm text-stone-400 md:flex-row md:items-center md:justify-between">
                <p>Northstar Journal is a starter blog built with Laravel, Livewire, and Tailwind.</p>
                <p>Start here, then replace the sample content with your own voice.</p>
            </div>
        </footer>
    </body>
</html>
