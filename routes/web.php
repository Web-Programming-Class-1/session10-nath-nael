<?php

use App\Http\Controllers\CoursesController;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});
Route::get('/product', function(){
    $lang = request('lang', 'id');
    App::setLocale($lang);
    $seatsCount = 0;
    return view('product', compact('lang', 'seatsCount'));

})->name('product');
Route::get('/{locale}/product', function(){
    $lang = request('lang');
    App::setLocale($lang);

    return view('product');
})->name('locale-product');


Route::get('courses', function () {
    $lang = request('lang', config('app.locale'));
    return redirect()->route('courses', ['lang' => $lang]);
});

Route::get('{lang}/courses', [CoursesController::class, 'index'])
    ->name('courses');