<?php namespace App\Http\Controllers\Backoffice;

use App\Http\Controllers\Controller;

class SystemController extends Controller
{
    public function load_reports()
    {
        $reports = \Session::get('reports');
        \Session::put('reports', []);

        return \Response::json($reports);
    }
}
