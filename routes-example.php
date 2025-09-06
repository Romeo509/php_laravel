<?php

// This is an example of what routes/web.php would look like in a Laravel application

// Basic GET route
Route::get('/', function () {
    return view('welcome');
});

// Route with parameter
Route::get('/user/{id}', function ($id) {
    return "User ID: " . $id;
});

// Route with optional parameter
Route::get('/post/{id?}', function ($id = 1) {
    return "Post ID: " . $id;
});

// Named route
Route::get('/profile', function () {
    return "User Profile";
})->name('profile');

// Route with controller
Route::get('/users', 'UserController@index');

// Resource route (creates multiple routes for CRUD operations)
Route::resource('posts', 'PostController');

// Route group with middleware
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return "Dashboard - Requires Authentication";
    });
    
    Route::get('/settings', function () {
        return "Settings - Requires Authentication";
    });
});

// Route group with prefix
Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        return "Admin Users Panel";
    });
    
    Route::get('/posts', function () {
        return "Admin Posts Panel";
    });
});

// API routes example (would typically be in routes/api.php)
Route::prefix('api')->group(function () {
    Route::get('/users', function () {
        return response()->json([
            'users' => [
                ['id' => 1, 'name' => 'John Doe'],
                ['id' => 2, 'name' => 'Jane Smith']
            ]
        ]);
    });
    
    Route::post('/users', function () {
        return response()->json(['message' => 'User created'], 201);
    });
});