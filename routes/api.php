<?php
use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\TaskController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::options('/{any}', function () {
    return response()->json([], 200);
})->where('any', '.*');

Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('me', [AuthController::class, 'me']);

    Route::apiResource('tasks', TaskController::class);
});

// Route::get('/tasks', function () {
//     return response()->json([
//         ['id' => 1, 'title' => 'Task One', 'completed' => false],
//         ['id' => 2, 'title' => 'Task Two', 'completed' => true],
//     ]);
// });

