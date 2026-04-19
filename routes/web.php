<?php

use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\PostController;
use App\Models\Post;
use Illuminate\Support\Facades\{DB, Route};
use Livewire\Volt\Volt;
use OpenAI\Laravel\Facades\OpenAI;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Admin\AIReportController;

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
});

// Route::get('/ai-report-generate', function () {
//     try {
//         $q = "Give me customer list which not ordered previously";
//         $prompt = "
//             You are a MySQL query generator.

//             RULES (VERY IMPORTANT):
//             - ONLY SELECT queries allowed
//             - NO INSERT, UPDATE, DELETE, DROP, ALTER
//             - NO subqueries that modify data
//             - ONLY read-only queries
//             - Always use valid MySQL syntax
//             - Always use proper parentheses in functions
//             - Never return explanation
//             - Return ONLY SQL

//             TABLES:
//             transactions (t)
//             transaction_sell_lines (tsl)
//             transaction_payments (tp)
//             products (p)
//             contacts (c)

//             COLUMNS:
//             transactions: id, transaction_date, final_total, payment_status, type
//             transaction_sell_lines: transaction_id, product_id, quantity, unit_price
//             transaction_payments: transaction_id, paid_on, amount, method
//             products: id, name, sku
//             contacts: id, contact_id, name, email, mobile

//             User request:
//             {$q}
//             ";

//             $response = Http::timeout(120)->post('http://localhost:11434/api/generate', [
//                 'model' => 'qwen2.5:7b',
//                 'prompt' => $prompt,
//                 'stream' => false
//             ]);

//             $sql = $response['response'];

//             // CLEAN SQL
//             $sql = preg_replace('/```sql|```/', '', $sql);
//             $sql = trim($sql);

//             // fix missing SUM brackets (basic patch)
//             $sql = str_replace('SUM ', 'SUM(', $sql);
//             $sql = preg_replace('/SUM\((.*?)\s\*/', 'SUM($1*', $sql);
//             dd($sql);
//             // VALIDATE
//             if (!str_starts_with(strtolower($sql), 'select')) {
//                 abort(403, 'Only SELECT allowed');
//             }

//             // EXECUTE
//             $result = DB::select($sql);

//             dd($result);
//             } catch (RateLimitException $e) {
//                 throw new Exception($e->getMessage());
//             }
// });


Route::group([
    'prefix' => 'ai-report-generate',
    'as' => 'ai-report-generate.',
    'controller' => AIReportController::class,
], function () {
    Route::get('/create', 'create')->name('create');
    Route::post('/execute', 'execute')->name('execute');
});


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

require __DIR__.'/auth.php';
