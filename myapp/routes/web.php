<?php

use Illuminate\Support\Facades\Route;
use App\Models\Tree;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and assigned to the "web"
| middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/trees', function () {
    $trees = Tree::all();   // or ->paginate(15) if you want pagination
    return view('trees.index', compact('trees'));
});
