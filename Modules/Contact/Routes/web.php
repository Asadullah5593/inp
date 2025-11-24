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

Route::group(
    [
        'prefix' => LaravelLocalization::setLocale(),
        'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'isInstalledCheck']
    ],
    function () {

    Route::prefix('contact')->group(function() {
        Route::group(['middleware' => ['loginCheck', 'XSS']], function () {
            Route::get('/', 'ContactController@index')->name('contact')->middleware('permissionCheck:contact_message_read');
            Route::get('/view/{id}', 'ContactController@show')->name('contact-view')->middleware('permissionCheck:contact_message_read');
            Route::post('/replay-email/{id}', 'ContactController@replayMail')->name('send-replay-email')->middleware('permissionCheck:contact_message_write');

            //contactus
            Route::get('/contactus', 'ContactController@contactus')->name('contactus');
            Route::get('/contactus/create', 'ContactController@create')->name('create-contactus');
            Route::post('/contactus/store', 'ContactController@store')->name('store-contactus');
            Route::get('/contactus/edit/{id}', 'ContactController@edit')->name('contactus-edit');
            Route::put('/contactus/update/{id}', 'ContactController@update')->name('update-contactus');

            //aboutus
            Route::get('/aboutus', 'AboutUsController@aboutus')->name('aboutus');
            Route::get('/aboutus/create', 'AboutUsController@create')->name('create-aboutus');
            Route::post('/aboutus/store', 'AboutUsController@store')->name('store-aboutus');
            Route::get('/aboutus/edit/{id}', 'AboutUsController@edit')->name('aboutus-edit');
            Route::put('/aboutus/update/{id}', 'AboutUsController@update')->name('update-aboutus');

            //terms_conditions
            Route::get('/terms_conditions', 'TermsConditionsController@termsConditions')->name('terms_conditions');
            Route::get('/terms_conditions/create', 'TermsConditionsController@create')->name('create-terms_conditions');
            Route::post('/terms_conditions/store', 'TermsConditionsController@store')->name('store-terms_conditions');
            Route::get('/terms_conditions/edit/{id}', 'TermsConditionsController@edit')->name('terms_conditions-edit');
            Route::put('/terms_conditions/update/{id}', 'TermsConditionsController@update')->name('update-terms_conditions');
 
        });
    });
});
