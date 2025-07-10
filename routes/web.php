<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NotesController;
use App\Models\Notes;

Route::get('/', function () {
    $notes = Notes::all();
    return view('home', ['notes' => $notes]); 
});

Route::get('/home', function () {
    return view('home'); 
});

Route::post('/edit-post/{note}', [PostController::Class, 'showEditScreen']);
Route::put('/edit-post/{note}', [PostController::Class, 'actuallyUpdatePost']);
Route::delete('/delete-post/{note}', [PostController::Class, 'deletePost']);


Route::post('/addNotes', [NotesController::class, 'addNotes']);
Route::get('/notes', [NotesController::class, 'showNotes']);
