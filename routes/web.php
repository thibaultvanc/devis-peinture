<?php



/*
** Web
*/
    Route::get('/', 'Web\BudgetController@step1');
    Route::any('/budget/step2', 'Web\BudgetController@step2');
    Route::any('/budget/step3', 'Web\BudgetController@step3');
    Route::any('/budget/finish', 'Web\BudgetController@finish');
    Route::any('/budget/test', 'Web\BudgetController@test');


Auth::routes();
