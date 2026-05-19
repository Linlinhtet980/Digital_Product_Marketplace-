<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Http\Requests\StoreProductRequest;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->get();
        return view('adminview.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('adminview.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request)
    {
        try{
            // 1. Cover Image
            $coverPath = $request->file('cover_image')->store('covers','public');

            // 2. Digital File
            $filePath = $request->file('file_path')->store('digital_products','local');

            Product::create([
                'title'         => $request->title,
                'slug'          => Str::slug($request->title) . '-' . uniqid(), // နာမည်တူရင် error အတက် ေအာင် uniqid() ခံထားရမယ်။
                'category_id'   => $request->category_id,
                'description'   => $request->description,
                'price'         => $request->price,
                'cover_image'   => $coverPath,
                'file_path'     => $filePath,
                'is_active'     => true,
            ]);

            return back()->with('success','Product uploaded successfully!');

        } catch (\Exception $e) {

            return back()-> with('error' , 'Something went wrong:' . $e->getMessage());
        }

    }

    public function edit(Product $product)
    {
        $categories = Category::all();
        return view('adminview.products.edit' , compact('product','categories'));
    }

    public function update(StoreProductRequest $request,Product $product)
    {
        if ($request->hasFile('cover_image')) {
            $product -> cover_image = $request->file('cover_image')->store('covers','public');
        }

        if ($request->hasFile('file_path')) {
            $product->file_path = $request ->file('file_path') -> store('digital_products','local');
        }

        $product->update([
            'title'     => $request->title,
            'category_id' => $request -> category_id,
            'description' => $request->description,
            'price' => $request -> price,
            'cover_image' => $product->cover_image,
            'file_path' => $product ->file_path,
        ]);

        return redirect()->route('products.index') -> with('success','Product update successfully!');
    }

    public function destroy(Product $product)
    {
        $product -> delete();
        return redirect()->route('products.index')->with('success','Product deleted successfully!');
    }
}


