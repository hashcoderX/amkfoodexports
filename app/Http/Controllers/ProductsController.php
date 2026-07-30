<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    public function addproduct()
    {
        $categorys = Category::all();
        return view('admin.products.addproducts', compact('categorys'));
    }

    public function create(Request $request)
    {

        $request->validate([
            'code'  => 'required',
            'category'  => 'required',
            'packing'  => 'required',
            'netwt'  => 'required',
            'description'  => 'required',
            'content_per_carton'  => 'required',
            'carton_dimensions'  => 'required',
            'netwt_per_carton'  => 'required',
            'gross_wt_carton'  => 'required',
        ]);

        $products = new products();

        // $catico = time() . rand(1, 100) . '.' . $request->icon_file->extension();
        // $request->icon_file->move(public_path('cat_icon'), $catico);

        $products->code = $request->code;
        $products->packing = $request->packing;
        $products->netwt = $request->netwt;
        $products->category = $request->category;
        $products->description = $request->description;
        $products->content_per_carton = $request->content_per_carton;
        $products->cartton_dimensions = $request->carton_dimensions;
        $products->netwt_per_carton = $request->netwt_per_carton;
        $products->gross_wt_per_carton = $request->gross_wt_carton;

        // echo $request->gross_wt_carton;

        $products->save();

        return redirect()->back();
    }

    public function viewproductlist($id, $category)
    {
        $products = products::where('category', $category)->paginate(10);
        return view('frontend.productlist', compact('products', 'category'));
    }

    public function listproduct()
    {
        $products = products::paginate(10);
        return view('admin.products.productlist', ['products' => $products]);
    }

    public function deleteproduct(Request $request){
           $id = $request->id;
           $product = products::find($id);
           $product->delete();
    }
}
