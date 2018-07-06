<?php namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;

class PageController extends Controller
{
    public function dashboard()
    {
        return view('backoffice.dashboard');
    }
}
