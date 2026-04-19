@php
    $publishedAtValue = old('published_at', optional($post->published_at)->format('Y-m-d\TH:i'));
@endphp

<div class="grid gap-6 lg:grid-cols-[1.4fr,0.7fr]">
    <div class="space-y-6">
        <div>
            <label for="title" class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Title</label>
            <input id="title" name="title" type="text" value="{{ old('title', $post->title) }}" class="w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-orange-400 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" required>
            @error('title') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="slug" class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Slug</label>
            <input id="slug" name="slug" type="text" value="{{ old('slug', $post->slug) }}" class="w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-orange-400 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" placeholder="Leave blank to generate from the title">
            @error('slug') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="excerpt" class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Excerpt</label>
            <textarea id="excerpt" name="excerpt" rows="4" class="w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-orange-400 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" required>{{ old('excerpt', $post->excerpt) }}</textarea>
            @error('excerpt') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="content" class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Content</label>
            <textarea id="content" name="content" rows="16" class="w-full rounded-3xl border border-zinc-300 bg-white px-4 py-4 text-sm leading-7 text-zinc-900 shadow-sm outline-none transition focus:border-orange-400 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" required>{{ old('content', $post->content) }}</textarea>
            @error('content') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="space-y-6">
        <div class="rounded-3xl border border-zinc-200 bg-white p-5 shadow-sm dark:border-zinc-700 dark:bg-zinc-900">
            <h2 class="text-lg font-semibold text-zinc-900 dark:text-white">Publishing</h2>

            <div class="mt-5 space-y-5">
                <div>
                    <label for="category" class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Category</label>
                    <input id="category" name="category" type="text" value="{{ old('category', $post->category) }}" class="w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-orange-400 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" required>
                    @error('category') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="reading_time" class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Reading time</label>
                    <input id="reading_time" name="reading_time" type="number" min="1" max="60" value="{{ old('reading_time', $post->reading_time ?: 5) }}" class="w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-orange-400 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white" required>
                    @error('reading_time') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="published_at" class="mb-2 block text-sm font-medium text-zinc-700 dark:text-zinc-200">Publish date</label>
                    <input id="published_at" name="published_at" type="datetime-local" value="{{ $publishedAtValue }}" class="w-full rounded-2xl border border-zinc-300 bg-white px-4 py-3 text-sm text-zinc-900 shadow-sm outline-none transition focus:border-orange-400 dark:border-zinc-700 dark:bg-zinc-900 dark:text-white">
                    <p class="mt-2 text-xs text-zinc-500 dark:text-zinc-400">Leave empty to keep this post as a draft.</p>
                    @error('published_at') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
                </div>

                <label class="flex items-start gap-3 rounded-2xl border border-zinc-200 p-4 dark:border-zinc-700">
                    <input name="is_featured" type="checkbox" value="1" @checked(old('is_featured', $post->is_featured)) class="mt-1 rounded border-zinc-300 text-orange-500 focus:ring-orange-400">
                    <span>
                        <span class="block text-sm font-medium text-zinc-800 dark:text-zinc-100">Feature this post</span>
                        <span class="mt-1 block text-xs text-zinc-500 dark:text-zinc-400">Featured posts are highlighted on the homepage.</span>
                    </span>
                </label>
                @error('is_featured') <p class="mt-2 text-sm text-red-500">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            <button type="submit" class="rounded-full bg-zinc-900 px-5 py-3 text-sm font-medium text-white dark:bg-white dark:text-zinc-900">
                {{ $submitLabel }}
            </button>
            <a href="{{ route('admin.posts.index') }}" class="rounded-full border border-zinc-300 px-5 py-3 text-sm font-medium text-zinc-700 dark:border-zinc-600 dark:text-zinc-200">
                Cancel
            </a>
        </div>
    </div>
</div>
