<?php

use Illuminate\Support\Facades\Route;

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

Route::get('/', 'PagesController@index')->name('landing_page');
Route::get('take_test','PagesController@testPage')->name('test_page');
Route::any('test','PagesController@startMainTestPage')->name('main_test_page');
Route::post('submit','LoadsController@submitResponses');
Route::get('result/{user_id}','PagesController@showResult');
Route::get('next_question/{prev_question}/{option}','LoadsController@getQuestions');

Route::group(['prefix' => 'admin','namespace' => 'Admin'], function () {
        Route::get('/','PagesController@login')->name('admin_login');
        Route::post('login','LoadsController@authenticate')->name('admin_login_action');

        Route::group(['prefix' => 'dashboard','middleware' => 'admin'], function () {
            Route::get('/','PagesController@home')->name('admin_home');
            Route::get('logout','LoadsController@logout')->name('admin_logout');
            Route::get('category','PagesController@addCategory')->name('category_page');
            Route::post('add_category','LoadsController@addCategory')->name('category_action');
            Route::get('make_default/{category_id}','LoadsController@makeDefault')->name('make_default_action');
            Route::get('change_status/{category_id}/{status}','LoadsController@activate')->name('activate');
            Route::get('new_question','PagesController@addQuestion')->name('new_question_page');
            Route::get('questions/{category_id}','PagesController@viewQuestions')->name('view_questions_page');
            Route::post('new_question','LoadsController@addQuestion')->name('new_question_action');
            Route::get('popup/{option_id}','PagesController@popupMessage')->name('popup_message_page');
            Route::post('submit_popup','LoadsController@popupMessage')->name('popup_message_action');
            Route::get('question_sequence/{category_id}','PagesController@sequence')->name('sequence_page');
            Route::get('options/{question_id}','LoadsController@getOptions');
            Route::post('add_sequence','LoadsController@addSequence')->name('sequence_submit');
            Route::get('delete/{question_id}','LoadsController@deleteQuestion')->name('delete_question');
            Route::get('results','PagesController@getResults')->name('results');
            Route::get('responses/{user_id}','LoadsController@retrieveResponses')->name('retrieve_responses');
        });

});
