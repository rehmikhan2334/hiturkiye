<?php

namespace App\Http\Controllers;

class AccountController extends Controller
{
    public function login()
    {
        return view('pages.account.login');
    }

    public function register()
    {
        return view('pages.account.register');
    }
}
