<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\DocsController;
use App\Http\Controllers\SsoController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Public Informational Pages
Route::get('/privacy', fn () => Inertia::render('Public/PrivacyPolicy'))->name('privacy');
Route::get('/terms', fn () => Inertia::render('Public/TermsOfUse'))->name('terms');
Route::get('/changelog', fn () => Inertia::render('Public/Changelog'))->name('changelog');
Route::get('/legal', fn () => Inertia::render('Public/LegalNotice'))->name('legal');
Route::get('/docs/{segment?}', [DocsController::class, 'show'])->name('docs');

use App\Models\Project;
use App\Models\ProjectGroup;

Route::get('/dashboard', function () {
    $user = auth()->user();
    $plan = $user->currentPlan();
    
    // Stats from shared DB
    $workspacesCount = $user->projectGroups()->count();
    $projectsCount = Project::whereIn('project_group_id', $user->projectGroups()->pluck('id'))->count();

    return Inertia::render('Dashboard', [
        'stats' => [
            'workspaces' => $workspacesCount,
            'projects' => $projectsCount,
            'max_workspaces' => $plan->features['max_workspaces'] ?? 0,
            'max_projects' => $plan->features['max_projects'] ?? 0,
        ],
        'currentPlan' => $plan,
    ]);
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Billing Routes
    Route::get('/billing', [BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/subscribe', [BillingController::class, 'subscribe'])->name('billing.subscribe');

    // Transaction Routes
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

    // SSO Gateway
    Route::get('/sso/launch', [SsoController::class, 'launch'])->name('sso.launch');
    Route::get('/sso/login', fn() => null)->name('sso.login'); // Placeholder for signing
});

require __DIR__.'/auth.php';
