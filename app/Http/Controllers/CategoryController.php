<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        return view('admin.category.category');
    }

    public function create(Request $request)
    {
        // 

        $request->validate([
            'category_name'  => 'required',
            'icon_file'  => 'required'
        ]);

        $categorys = new Category();

        $catico = time() . rand(1, 100) . '.' . $request->icon_file->extension();
        $request->icon_file->move(public_path('cat_icon'), $catico);

        $categorys->category = $request->category_name;
        $categorys->iconurl = $catico;
        $categorys->status = "active";

        $categorys->save();

        return redirect()->back();
    }

    public function viewCatvice($category)
    {
        $categories = Category::all();
        $categoryData = Category::where('category', $category)->first();

        return view('categories', compact('posts', 'categories', 'category', 'lastPostVedio','categoryData'));
    }

    public function categoryList(){
        $categories = Category::paginate(10);
        return view('admin.category.categoryList', ['categories' => $categories]);
    }

    public function updateStage($id,$state){
         if(Category::where("id", $id)){
             $category = Category::find($id);
             $category->status = $state;
             $category->save();

             return redirect()->back();
         }
    }
}
