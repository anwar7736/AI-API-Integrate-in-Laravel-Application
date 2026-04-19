<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::query()->firstOrCreate([
            'email' => 'test@example.com',
        ], [
            'name' => 'Test User',
            'password' => 'password',
        ]);

        if (Post::query()->exists()) {
            return;
        }

        Post::factory()
            ->count(6)
            ->for($user)
            ->create();

        Post::factory()
            ->for($user)
            ->featured()
            ->create([
                'title' => 'How to turn a starter kit into a real publishing platform',
                'slug' => 'starter-kit-to-publishing-platform',
                'category' => 'Engineering',
                'excerpt' => 'A practical walkthrough for shaping a Laravel starter app into a blog your readers can actually use.',
                'content' => implode("\n\n", [
                    'Starting with a clean starter kit is a strength, not a weakness. You already have authentication, layout primitives, and a stable foundation for building the public experience.',
                    'The next step is deciding what makes a post useful to readers. Titles, excerpts, categories, publication dates, and readable article layouts matter more than overcomplicated admin flows on day one.',
                    'Once your public pages feel coherent, you can layer in editing tools, comments, search, and richer media. A blog grows best when the structure is simple and the content pipeline stays clear.',
                ]),
                'reading_time' => 6,
                'published_at' => now()->subDays(2),
            ]);

        Post::factory()
            ->count(2)
            ->for($user)
            ->draft()
            ->create();
    }
}
