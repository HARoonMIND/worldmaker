<?php

/*
|--------------------------------------------------------------------------
| Homepage Management Routes
|--------------------------------------------------------------------------
|
| These routes handle homepage content management for admin users
|
*/

Route::group(['prefix' => 'admin/homepage', 'middleware' => ['web', 'auth']], function () {

    // Homepage management dashboard
    Route::get('/', 'HomepageController@adminIndex')->name('admin.homepage.index');

    // Content management
    Route::post('content/store', 'HomepageController@storeContent')->name('admin.homepage.content.store');
    Route::put('content/{id}', 'HomepageController@updateContent')->name('admin.homepage.content.update');
    Route::delete('content/{id}', 'HomepageController@deleteContent')->name('admin.homepage.content.delete');

    // Category management
    Route::post('category/store', 'HomepageController@storeCategory')->name('admin.homepage.category.store');
    Route::put('category/{id}', 'HomepageController@updateCategory')->name('admin.homepage.category.update');
    Route::delete('category/{id}', 'HomepageController@deleteCategory')->name('admin.homepage.category.delete');

    // Stats management
    Route::post('stat/store', 'HomepageController@storeStat')->name('admin.homepage.stat.store');
    Route::put('stat/{id}', 'HomepageController@updateStat')->name('admin.homepage.stat.update');
    Route::delete('stat/{id}', 'HomepageController@deleteStat')->name('admin.homepage.stat.delete');
});

// Public homepage route
Route::get('/', 'HomepageController@index')->name('homepage');
