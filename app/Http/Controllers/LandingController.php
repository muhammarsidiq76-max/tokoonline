<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        // Mengarahkan tampilan landing page ke login
        return redirect()->route('login');
    }
}