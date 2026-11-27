<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    public function index()
    {
        $products = Product::with('images')->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully.',
            'data' => $products,
        ]);
    }

    public function store(Request $request)
    {
        $validate = $request->validate([
            'name' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
            'images' => ['nullable', 'array'],
            'images.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],

        ]);

        $products = Product::create([
            'name' => $validate['name'],
            'price' => $validate['price'],
            'stock' => $validate['stock'],
            'description' => $validate['description'] ?? null
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                //public/products/image1.png
                $path = $image->store('products', 'public');
                $products->images()->create(['image' => $path]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully.',
            'data' => $products
        ], 201);
    }

    public function update(Request $request, $id)
    // 1.find existing product 
    {
        $product = Product::findOrFail($id);

        //2. validate the request data
        $validate = $request->validate([
            'name' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'description' => ['nullable', 'string'],
        ]);

        //3. Update existing product
        $product->update([
            'name' => $validate['name'],
            'price' => $validate['price'],
            'stock' => $validate['stock'],
            'description' => $validate['description'] ?? null
        ]);

        // 4. if new images were uploaded
        if ($request->hasFile('images')) {

            // delete old image files
            foreach ($product->images as $oldImage) {
                Storage::disk('public')->delete($oldImage->image);
            }

            // delete old image records from products-images table
            $product->images()->delete();

            //store new images
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $product->images()->create(['image' => $path]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Update Product Successfully',
            'data' => $product
        ]);
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        foreach ($product->images as $oldImage) {
            Storage::disk('public')->delete($oldImage->image);
        }

        $product->images()->delete();
        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Deleted Product successfully.',
            'data' => $product
        ]);
    }

    public function show($id)
    {
        $product = Product::findOrFail($id);

        return response()->json([
            'success' => true,
            'message' => 'Product retrieved successfully.',
            'data' => $product
        ]);
    }
}
