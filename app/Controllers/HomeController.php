<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class HomeController extends BaseController
{
    public function index()
    {
        if (!auth()->loggedIn()) {
            return redirect()->to(config('Auth')->logoutRedirect());
        }

        return view('dashboard');
    }
}
