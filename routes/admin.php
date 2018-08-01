<?php

Route::get('/', 'PageController@dashboard');


Route::get('/budget/step1', 'Web\BudgetController@step1');
Route::any('/budget/step2', 'Web\BudgetController@step2');
Route::any('/budget/step3', 'Web\BudgetController@step3');
Route::any('/budget/finish', 'Web\BudgetController@finish');
Route::any('/budget/test', 'Web\BudgetController@test');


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


Route::get('/home', 'HomeController@index')->name('home');
