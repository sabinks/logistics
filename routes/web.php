<?php

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
Route::get('/stock', function(){ return view('stock.index'); })->middleware('auth');
Route::get('/summary', function(){ return view('stock.index'); });


Route::get('/equipment/create', 'EquipmentController@create');
Route::get('/equipment', 'EquipmentController@index');
Route::get('/equipment/delete/{id}', 'EquipmentController@delete');
Route::get('/equipment/search/{eqid}', 'EquipmentController@search');
Route::get('/equipment/search/{eqcat}/{eqsite}', 'EquipmentController@searchParam');
Route::get('/equipment/list/{eqsite}/{eqcat}', 'EquipmentController@eqList');

Route::get('/instock/search', 'InstockController@search');
Route::get('/instock/create', 'InstockController@create');
Route::get('/instock', 'InstockController@index');

Route::get('/outstock/search', 'OutstockController@search');
Route::get('outstock/create', 'OutstockController@create');
Route::get('outstock', 'OutstockController@index');
Route::get('/outstock/outchgvalue', 'OutstockController@outChgValue');

Route::get('/report/summary/{site}', 'ReportController@report');
Route::get('/report/changevalue', 'ReportController@changeValue');

Route::get('/eqdispatch/create','EqdispatchController@create');
Route::get('/eqdispatch', 'EqdispatchController@index');
Route::get('/eqdispatch/outchgvalue', 'EqdispatchController@outChgValue');