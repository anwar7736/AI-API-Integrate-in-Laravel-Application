<?php

use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use Illuminate\Support\Facades\{DB, Route};
use Livewire\Volt\Volt;
use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Admin\AIReportController;
use App\Http\Controllers\Auth\FaceLoginController;

Route::get('/ai-suggestion', function () {
    try {
        $response = Http::withHeaders([
            'Content-Type' => 'application/json',
            'X-goog-api-key' => env('GEMINI_API_KEY'),
        ])->post(
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent',
            [
                "contents" => [
                    [
                        "parts" => [
                            [
                                "text" => "Give me a suggestion to buy an android phone within 20,000 BDT"
                            ]
                        ]
                    ]
                ]
            ]
        );

        dd($response['candidates'][0]['content']['parts'][0]['text']);
    } catch (RateLimitException $e) {
        throw new Exception('Rate limit exceeded. Try again later.');
    }
})->middleware('auth')->name('ai-suggestion');

Route::group([
    'prefix' => 'ai-report-generate',
    'as' => 'ai-report-generate.',
    'controller' => AIReportController::class,
    // 'middleware' => ['auth']
], function () {
    Route::get('/create', 'create')->name('create');
    Route::post('/execute', 'execute')->name('execute');
});

Route::view('/ai_age_gender', 'ai_age_gender.create')->name('ai_age_gender.create');
Route::view('/ai_video_play_pause', 'ai_video_play_pause.create')->name('ai_video_play_pause.create');

Route::get('/', [PostController::class, 'home'])->name('home');
Route::get('/posts', [PostController::class, 'index'])->name('posts.index');
Route::get('/posts/{post}', [PostController::class, 'show'])->name('posts.show');

Route::get('dashboard', function () {
    return view('dashboard', [
        'stats' => [
            'published' => Post::query()->published()->count(),
            'drafts' => Post::query()->whereNull('published_at')->count(),
            'featured' => Post::query()->published()->where('is_featured', true)->count(),
        ],
        'recentPosts' => Post::query()
            ->latest('updated_at')
            ->take(5)
            ->get(),
    ]);
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Route::resource('dashboard/posts', AdminPostController::class)
        ->except('show')
        ->names('admin.posts');

    Volt::route('settings/profile', 'settings.profile')->name('settings.profile');
    Volt::route('settings/password', 'settings.password')->name('settings.password');
    Volt::route('settings/appearance', 'settings.appearance')->name('settings.appearance');
});

Route::post('/face-register', [FaceLoginController::class,'fetchRegister'])->middleware('auth');
Route::post('/face-login', [FaceLoginController::class,'login']);

require __DIR__.'/auth.php';
