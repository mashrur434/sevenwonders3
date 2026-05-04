<?php

namespace App\Http\Controllers;

use App\Models\SocialLink;

class HomeController extends Controller
{
    public function index()
    {
        $socials = SocialLink::all();

        return view('welcome', compact('socials'));
    }
}
