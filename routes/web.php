<?php
 
use App\Http\Controllers\AreaController;
use App\Http\Controllers\Example01Controller;
use App\Http\Controllers\MultabController;
use App\Http\Controllers\PaymentController;
use Illuminate\Support\Facades\Route;
 
Route::get('/', function () {
    return view('welcome');
});
 
Route::controller(Example01Controller::class)
    ->prefix('/example-01')
    ->name('example-01.')
    ->group(static function (): void {
        Route::get('', 'showForm')->name('form');
        Route::post('', 'showResult')->name('result');
    });
 
Route::controller(AreaController::class)
->prefix(('/area'))
->name('area.')
->group(static function(): void {
    Route::get('','showForm')->name('form');
    Route::post('','showResult')->name('result');
});
 
Route::controller(MultabController::class)
   ->prefix('/mul-tab')
   ->name('mul-tab.')
   ->group(static function () {
       Route::get('/', 'showForm')->name('form');
       Route::get('/result', 'showResult')->name('result');
});
 
 
Route::controller(PaymentController::class)
->prefix(('/payment'))
->name('payment.')
->group(static function(): void {
    Route::get('','showForm')->name('form');
    Route::post('','showResult')->name('result');
});