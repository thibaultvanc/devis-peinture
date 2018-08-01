<?php namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class PageController extends Controller
{
    public function dashboard()
    {
        $route = 'dashboard';
        $menu = 'dashboard';
        $user = Auth::user();
        return view('admin.dashboard', compact('user', 'menu', 'route'));
    }
}
