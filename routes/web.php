<?php

declare(strict_types=1);

use App\Http\Controllers\ClientController;
use App\Http\Controllers\ClientSearchController;
use App\Http\Controllers\ContactFormController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectFilterController;
use App\Http\Controllers\ProjectSearchController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReportExportController;
use App\Http\Controllers\RetainerController;
use App\Http\Controllers\RunningTimerSessionController;
use App\Http\Controllers\Settings\DatabaseBackupController;
use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\PreferencesController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\TimeEntryController;
use App\Http\Controllers\TimerSessionCompletionController;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => view('welcome'))->name('home');
Route::post('contact', ContactFormController::class)->middleware('throttle:5,1')->name('contact.submit');

Route::redirect('simple-time-tracker', '/');
Route::view('time-tracker-for-freelancers', 'marketing.time-tracker-for-freelancers')->name('marketing.time-tracker-for-freelancers');
Route::view('time-tracker-for-small-business', 'marketing.time-tracker-for-small-business')->name('marketing.time-tracker-for-small-business');
Route::view('project-time-tracking', 'marketing.project-time-tracking')->name('marketing.project-time-tracking');
Route::view('time-tracker-for-virtual-assistants', 'marketing.time-tracker-for-virtual-assistants')->name('marketing.time-tracker-for-virtual-assistants');

Route::view('blog', 'blog.index')->name('blog.index');
Route::get('blog/{slug}', function (string $slug): View {
    $article = config('blog')[$slug] ?? null;

    abort_if($article === null, 404);

    return view('blog.show', ['article' => $article, 'slug' => $slug]);
})->where('slug', '[a-z0-9-]+')->name('blog.show');

Route::view('/llms.txt', 'llms');

Route::get('sitemap.xml', fn () => response()->view('sitemap')->header('Content-Type', 'application/xml'))->name('sitemap');

Route::get('dashboard', DashboardController::class)
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::view('documentation', 'documentation')->name('documentation');

    // Client routes
    Route::get('clients', [ClientController::class, 'index'])->name('clients.index');
    Route::get('clients/create', [ClientController::class, 'create'])->name('clients.create');
    Route::post('clients', [ClientController::class, 'store'])->name('clients.store');
    Route::get('clients/{client}/edit', [ClientController::class, 'edit'])->name('clients.edit');
    Route::put('clients/{client}', [ClientController::class, 'update'])->name('clients.update');
    Route::patch('clients/{client}', [ClientController::class, 'update']);
    Route::delete('clients/{client}', [ClientController::class, 'destroy'])->name('clients.destroy');

    // Project routes
    Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');
    Route::get('projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::patch('projects/{project}', [ProjectController::class, 'update']);
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // TimeEntry routes
    Route::get('time-entries', [TimeEntryController::class, 'index'])->name('time-entries.index');
    Route::get('time-entries/create', [TimeEntryController::class, 'create'])->name('time-entries.create');
    Route::post('time-entries', [TimeEntryController::class, 'store'])->name('time-entries.store');
    Route::get('time-entries/{timeEntry}/edit', [TimeEntryController::class, 'edit'])->name('time-entries.edit');
    Route::put('time-entries/{timeEntry}', [TimeEntryController::class, 'update'])->name('time-entries.update');
    Route::patch('time-entries/{timeEntry}', [TimeEntryController::class, 'update']);
    Route::delete('time-entries/{timeEntry}', [TimeEntryController::class, 'destroy'])->name('time-entries.destroy');

    // RunningTimerSession routes
    Route::get('running-timer-session/edit', [RunningTimerSessionController::class, 'edit'])->name('running-timer-session.edit');
    Route::post('running-timer-session', [RunningTimerSessionController::class, 'store'])->name('running-timer-session.store');
    Route::put('running-timer-session', [RunningTimerSessionController::class, 'update'])->name('running-timer-session.update');
    Route::delete('running-timer-session', [RunningTimerSessionController::class, 'destroy'])->name('running-timer-session.destroy');

    // Timer completion route
    Route::post('running-timer-session/completion', TimerSessionCompletionController::class)->name('running-timer-session.completion');

    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('report-exports', ReportExportController::class)->name('report-exports.show');

    Route::get('retainers', [RetainerController::class, 'index'])->name('retainers.index');
    Route::put('retainers/timezone', [RetainerController::class, 'updateTimezone'])->name('retainers.timezone.update');
    Route::get('retainers/{client}/edit', [RetainerController::class, 'edit'])->name('retainers.edit');
    Route::put('retainers/{client}', [RetainerController::class, 'update'])->name('retainers.update');

    Route::get('project-filter', ProjectFilterController::class)->name('project-filter');

    Route::get('clients-search', ClientSearchController::class)->name('clients-search.index');
    Route::get('projects-search', ProjectSearchController::class)->name('projects-search.index');

    Route::get('settings', SettingsController::class)
        ->name('settings');

    Route::prefix('settings')->as('settings.')->group(function () {
        Route::singleton('profile', ProfileController::class)->only(['edit', 'update']);
        Route::get('profile/delete', [ProfileController::class, 'delete'])->name('profile.delete');
        Route::post('profile/delete', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::singleton('password', PasswordController::class)->only(['edit', 'update']);
        Route::singleton('preferences', PreferencesController::class)->only(['edit', 'update']);
        Route::get('database-backup', [DatabaseBackupController::class, 'download'])
            ->middleware('throttle:3,1')
            ->name('database-backup.download');
    });
});
