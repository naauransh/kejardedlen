<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MytasksController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TeamInvitationController;
use App\Http\Controllers\TeamTaskController;
use App\Http\Controllers\UserController;
use App\Models\Rating;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {

    $ratings = Rating::with('user')
        ->latest()
        ->get();

    $totalRatings = $ratings->count();

    $averageRating = $totalRatings > 0
        ? round($ratings->avg('rating'), 1)
        : 0;

    $ratingCounts = [];

    for ($i = 1; $i <= 5; $i++) {
        $ratingCounts[$i] = $ratings->where('rating', $i)->count();
    }

    return view('welcome', compact(
        'ratings',
        'totalRatings',
        'averageRating',
        'ratingCounts'
    ));
})->name('home');


Auth::routes();

Route::post('/api/chat', [ChatController::class, 'sendMessage']);

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('user.dashboard');
    Route::post('/rating', [RatingController::class, 'store'])->name('user.rating.store');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('profile.update');

    Route::prefix('mytasks')->name('user.mytasks.')->group(function () {
        Route::get('/', [MytasksController::class, 'index'])->name('index');
        Route::get('/create', [MytasksController::class, 'create'])->name('create');
        Route::post('/', [MytasksController::class, 'store'])->name('store');
        Route::get('/{id}/detail', [MytasksController::class, 'detail'])->name('detail');
        Route::get('/{id}/edit', [MytasksController::class, 'edit'])->name('edit');
        Route::put('/{id}', [MytasksController::class, 'update'])->name('update');
        Route::delete('/{id}', [MytasksController::class, 'delete'])->name('delete');
        Route::post('/{id}/subtasks', [MytasksController::class, 'storeSubtask'])->name('subtasks.store');
        Route::delete('/{id}/subtasks/{subtaskId}', [MytasksController::class, 'deleteSubtask'])->name('subtasks.delete');
        Route::patch('/{id}/subtasks/{subtaskId}/toggle', [MytasksController::class, 'toggleSubtask'])->name('subtasks.toggle');
        Route::patch('/{id}/status', [MytasksController::class, 'updateStatus'])->name('status');
    });

    Route::prefix('teamtasks')->name('user.teamtasks.')->group(function () {
        Route::get('/', [TeamController::class, 'index'])->name('index');
        Route::get('/createteam', [TeamController::class, 'create'])->name('createteam');
        Route::post('/', [TeamController::class, 'store'])->name('store');
        Route::get('{teamId}/invite', [TeamController::class, 'invite'])->name('invite');
        Route::post('{teamId}/invite', [TeamController::class, 'storeInvite'])->name('storeInvite');
        Route::get('/{teamId}/managemember', [TeamController::class, 'manageMember'])->name('managemember');
        Route::put('/{teamId}/update', [TeamController::class, 'update'])->name('managemember.update');
        Route::delete('/{teamId}/member/{userId}', [TeamController::class, 'removeMember'])->name('managemember.delete');
        Route::delete('/{teamId}/delete', [TeamController::class, 'destroy'])->name('deleteteam');

        Route::get('/{teamId}/thetask', [TeamTaskController::class, 'index'])->name('thetask');
        Route::get('/{teamId}/create', [TeamTaskController::class, 'create'])->name('create');
        Route::post('/{teamId}/create', [TeamTaskController::class, 'store'])->name('tasks.store');
        Route::patch('/task/{id}/status', [TeamTaskController::class, 'updateStatus'])->name('status');
        Route::get('/task/{id}/detail', [TeamTaskController::class, 'detail'])->name('detail');
        Route::get('/task/{id}/edit', [TeamTaskController::class, 'edit'])->name('edit');
        Route::put('/task/{id}/update', [TeamTaskController::class, 'update'])->name('update');
        Route::delete('/task/{id}/delete', [TeamTaskController::class, 'delete'])->name('delete');
        Route::post('/task/{id}/subtasks', [TeamTaskController::class, 'storeSubtask'])->name('subtasks.store');
        Route::patch('/task/{id}/subtasks/{subtaskId}/toggle', [TeamTaskController::class, 'toggleSubtask'])->name('subtasks.toggle');
        Route::delete('/task/{id}/subtasks/{subtaskId}', [TeamTaskController::class, 'deleteSubtask'])->name('subtasks.delete');

        Route::post('/invitations/{invitationId}/accept', [TeamInvitationController::class, 'accept'])->name('invitations.accept');
        Route::post('/invitations/{invitationId}/reject', [TeamInvitationController::class, 'reject'])->name('invitations.reject');
    });
});
