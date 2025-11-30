<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //
    public function authUser (){
        $user = Auth::user();

        return view('pages.auth.user-auth', compact('user'));
    }
}
