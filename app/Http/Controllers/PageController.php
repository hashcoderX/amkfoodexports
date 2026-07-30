<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;

class PageController extends Controller
{
    
   
    
    public function index()
    {
        try {
            $categorys = Category::where('status', 'active')
                ->limit(8)
                ->get();
        } catch (QueryException $exception) {
            // Keep homepage available even when local DB is not configured.
            $categorys = collect();
        }

        return view('frontend.index', compact('categorys'));
    }

    public function about()
    {
        return view('frontend.aboutus');
    }

    public function products(){
        try {
            $categorys = Category::all();
        } catch (QueryException $exception) {
            $categorys = collect();
        }
        return view('frontend.ourproduct', compact('categorys'));
    }

    public function contact(){
        return view('frontend.contactus');
    }
}
