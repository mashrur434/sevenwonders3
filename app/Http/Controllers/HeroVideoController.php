<?php



namespace App\Http\Controllers;

use App\Models\HeroVideo;

class HeroVideoController extends Controller
{
    public function index()
    {
        // Get all videos (for multiple display)
        $heroes = HeroVideo::latest()->get();

        return view('welcome', compact('heroes'));
    }
}
