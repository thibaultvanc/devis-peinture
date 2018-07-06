<?php

Route::get('/', 'PageController@dashboard');


// Users
//Route::any('/users/login', 'UserController@login');
//Route::get('/users/logout', 'UserController@logout');
Route::any('/users/list', 'UserController@_list');
Route::get('/users/edit/{id?}', 'UserController@edit');
Route::post('/users/save', 'UserController@save');
Route::post('/users/delete', 'UserController@delete');



// Budgets
Route::any('/projects/list', 'ProjectController@_list');
Route::get('/projects/edit/{id?}', 'ProjectController@edit');
Route::post('/projects/save', 'ProjectController@save');
Route::post('/projects/delete', 'ProjectController@delete');

// Tasks
Route::post('/tasks/add', 'TaskController@add');
Route::post('/tasks/save', 'TaskController@save');
Route::post('/tasks/delete', 'TaskController@delete');

Auth::routes();

Route::get('/home', 'HomeController@index')->name('home');
