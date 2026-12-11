<?php

use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\SessionsController;
use App\Http\Controllers\IdeaController;
use App\Models\Idea;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {

    return 'Placeholder for this home page';
});
Route::middleware('auth')->group(function () {
    // Index
    Route::get('/ideas', [IdeaController::class, 'index'])->middleware('auth');

    // Create
    Route::get('/ideas/create', [IdeaController::class, 'create']);

    // Store
    Route::post('/ideas', [IdeaController::class, 'store']);

    // Show
    Route::get('/ideas/{idea}', [IdeaController::class, 'show']);

    // Edit
    Route::get('/ideas/{idea}/edit', [IdeaController::class, 'edit']);

    // Update
    Route::patch('/ideas/{idea}', [IdeaController::class, 'update']);

    // Delete
    Route::delete('/ideas/{idea}', [IdeaController::class, 'destroy']);
});



Route::middleware('guest')->group(function () {

    Route::get('/register', [RegisteredUserController::class, 'create']);
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [SessionsController::class, 'create'])
        ->name('login');

    Route::post('/login', [SessionsController::class, 'store']);
});

Route::delete('/logout', [SessionsController::class, 'destroy'])
    ->middleware('auth');

    
// Admin
Route::get('/admin', function () {
    
    //Gate::authorize('isAdmin');

    return 'Admin Page here';
});
//Register 

// Route::get('/about', function () {
//     return view('about');
// });

// Route::get('/contact', function () {
//     return view('contact');
// });

// Route::view('/about','about');
// Route::view('/contact','contact');
// Route::get('/',function(){
// return view('welcome',[
// 'tasks'=> ['Go to the market',
// 'Walk the dog',
// 'Watch Tutorial Videos',
// ],
// ]);

// });
