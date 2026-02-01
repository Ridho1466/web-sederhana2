<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Request;


class HomeController extends Controller
{
    public function __invoke()
    {
        return view('home');
    }
}













?>
