<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Http\middleware\RoleMiddleware;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            return view('dashboards.admin');
        } elseif ($user->role === 'responsable') {
            return view('dashboards.responsable');
        } else {
            return view('dashboards.employe');
        }
    }
}
