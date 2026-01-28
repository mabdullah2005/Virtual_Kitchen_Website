<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/list', [RecipeController::class, 'list'])->name('list');

Route::get("/recipe/{id}", [RecipeController::class, 'recipe'])->name('recipe');

Route::get("recipe/{id}/edit", [RecipeController::class, 'edit'])->name('edit');

Route::put("/recipe/{id}", [RecipeController::class, 'updateRecipe'])->name('update');

Route::get('/add', function(){
    return view('add');
})->name('add');

Route::post('/add', [RecipeController::class, 'addRecipe'])->name('addRecipe');

Route::get('/delete/{id}', [RecipeController::class, 'delete'])->name('delete');

Route::get('/searchResults', [RecipeController::class, 'search'])->name('searchResults');

Route::get('/myRecipes', [RecipeController::class, 'myRecipes'])->name('myRecipes');

Auth::routes();
Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
