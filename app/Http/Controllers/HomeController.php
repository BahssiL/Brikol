<?php


namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $role = Auth::user()->role;

        if ($role === 'worker') {
            return redirect('/worker/dashboard');
        } elseif ($role === 'client') {
            return redirect('/client/dashboard');
        } elseif ($role === 'admin') {
            return redirect('/admin/dashboard');
        }

        return redirect('/');
    }
}
