<?php

use Illuminate\Support\Facades\Route;
Use App\Http\Controllers\ForumController;
use App\Http\Controllers\ForumController as ControllersForumController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});
// Route utama
Route::get('/', [ForumController::class, 'index'])->name('home');

// Authentication
Route::post('/login', [ForumController::class, 'login'])->name('login');
Route::post('/register', [ForumController::class, 'register'])->name('register');
Route::post('/logout', [ForumController::class, 'logout'])->name('logout');

// Questions
Route::post('/question', [ForumController::class, 'postQuestion'])->name('question.post');
Route::put('/question/{id}', [ForumController::class, 'updateQuestion'])->name('question.update');
Route::delete('/question/{id}', [ForumController::class, 'deleteQuestion'])->name('question.delete');
Route::get('/question/{id}', function($id) {
    $question = \App\Models\Question::find($id);
    return response()->json($question);
});

// Answers
Route::post('/answer', [ForumController::class, 'postAnswer'])->name('answer.post');
Route::put('/answer/{id}', [ForumController::class, 'updateAnswer'])->name('answer.update');
Route::delete('/answer/{id}', [ForumController::class, 'deleteAnswer'])->name('answer.delete');
Route::get('/answer/{id}', function($id) {
    $answer = \App\Models\Answer::find($id);
    return response()->json($answer);
});

// Comments
Route::post('/comment', [ForumController::class, 'postComment'])->name('comment.post');

// Follow
Route::post('/follow/{userId}', [ForumController::class, 'follow'])->name('follow');
Route::post('/unfollow/{userId}', [ForumController::class, 'unfollow'])->name('unfollow');

// Votes
Route::post('/vote/up/{answerId}', [ForumController::class, 'upvote'])->name('vote.up');
Route::post('/vote/down/{answerId}', [ForumController::class, 'downvote'])->name('vote.down');