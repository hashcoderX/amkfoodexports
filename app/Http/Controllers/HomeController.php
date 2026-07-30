<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\OurMenu;
use App\Models\Team;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // public function index(){
    //      $categories = Category::where("status", "active")->get();

    //      $startermenuItems = OurMenu::where('category', "STARTERS")->where("status","active")->get();
    //      $maindishes = OurMenu::where('category', "MAIN DISHES")->where("status","active")->get();
    //      $deserts = OurMenu::where('category', "DESERTS")->where("status","active")->get();
    //      $drinks = OurMenu::where('category', "DRINKS")->where("status","active")->get();

    //      $menuItems = OurMenu::where("status","active")->get();

    //      $teams = Team::all();

    //      $todayspecialItems = OurMenu::where('isspecial', 'yes')->where('status', 'active')->get();
    //      return view('home', compact('categories','startermenuItems','maindishes','deserts','drinks','todayspecialItems','teams','menuItems'));
    // }

    public function signup()
    {
        return view('signup');
    }

    public function login()
    {
        return view('login');
    }

    public function logadmin()
    {
        return view('admin.admin_login');
    }

    public function placeDashbord()
    {
        return view('admin.admin_dashbord');
    }
}

