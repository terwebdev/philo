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

Auth::routes();
Route::get('logout', '\App\Http\Controllers\Auth\LoginController@logout');

Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');
Route::get('/dashboard', 'DashboardController@mockup')->name('dashboard');

// Route::get('/dashboard', 'DashboardController@mm')->name('dashboard');

Route::get('/get-submenus/{groupNumber}', 'DashboardController@getSubMenus');


Route::get('/dashboard/group/{region_id}/{branch_id}/{group_name}', 'DashboardController@showSubMenu')->name('dashboard.group');
Route::get('/dashboard/group_main/{region_id}/{branch_id}/{group_name}', 'DashboardController@showSubMenuRefGroup')->name('dashboard.group_10');


Route::group(['middleware' => ['auth']], function () {

    Route::get('/force-reset-password', 'Auth\ForceResetPasswordController@showForm')->name('password.force.reset');
    Route::post('/force-reset-update', 'Auth\ForceResetPasswordController@update')->name('password.force.update');

    
    Route::get('/api/chart/4', 'ReportController@getDataChart04');

});




Route::group(['middleware' => ['auth', 'level:2,3,4,5' , 'force.reset']], function () {
    Route::get('/report', 'ReportController@index')->name('report');
    // Route::get('/report/level2', 'ReportController@index')->name('page.level2');
    // Route::get('/report/level3', 'ReportController@index')->name('page.level3');
});


Route::group(['middleware' => ['auth', 'level:4', 'force.reset']], function () {
    Route::get('/report/level4', 'ReportController@indexLevel4')->name('report.level4');
});

Route::group(['middleware' => ['auth', 'level:5']], function () {
    Route::get('report/admin', 'AdminReportController@index')->name('admin.users');
    Route::post('/report/admin/{id}/change-password','AdminReportController@changePassword')->name('admin.users.change-password');
});


