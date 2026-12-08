<?php
use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
Route::get('/', function () {
    return view('welcome');
});
Route::get('/skibidi', function () {
    return 'Welkom bij mijn skibidi Laravel-applicatie';
});
Route::get('/over-mij', function () {
    return '<h1>Over mij</h1>
            <p>Ik ben Dylan en ik volg de opleiding Software Developer</p>
            <p>en ik hou van slapen</p>';
});
Route::get('/over-mij', function () {
return view('over-mij');
});

Route::get(
    '/projecten',
    [ProjectController::class, 'index']
)->name('projecten.index');

Route::get(
    '/projecten/aanbevolen',
    [ProjectController::class, 'aanbevolen']
);

Route::get('/profiel', [ProfileController::class, 'index']);

Route::get(
    '/projecten/create',
    [ProjectController::class, 'create']
)->name('projecten.create');

Route::post(
    '/projecten',
    [ProjectController::class, 'store']
)->name('projecten.store');

Route::get(
    '/projecten/{project}',
    [ProjectController::class, 'show']
)->name('projecten.show');

Route::get(
    '/projecten/{project}/edit',
    [ProjectController::class, 'edit']
)->name('projecten.edit');

Route::put(
    '/projecten/{project}',
    [ProjectController::class, 'update']
)->name('projecten.update');

Route::delete(
    '/projecten/{project}',
    [ProjectController::class, 'destroy']
)->name('projecten.destroy');
Route::get(
    '/categorieen/{category}',
    [CategoryController::class, 'show']
)->name('categorieen.show');