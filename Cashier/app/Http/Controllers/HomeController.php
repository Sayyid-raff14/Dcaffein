<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Show the landing page with menu.
     */
    public function index()
    {
        $categories = Category::with(['menus' => function($query) {
            $query->where('is_available', true);
        }])->get();

        return view('home', compact('categories'));
    }
}
