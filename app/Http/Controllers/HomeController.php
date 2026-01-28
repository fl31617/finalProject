<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\Sightseeing;

class HomeController extends Controller
{
    public function index() : View
    {
        $sightseeings = Sightseeing::latest()->limit(5)->get();
        return view('pages.home')->with('sightseeings', $sightseeings);
    }
}
