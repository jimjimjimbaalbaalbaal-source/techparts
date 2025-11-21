<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class ProductController extends Controller
{
    // 1. Home Page
    public function index(Request $request){
        $search = $request->input('search');
        $products = Product::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('cat', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();
        return view('home', compact('products', 'search'));
    }

    // 2. Admin List
    public function manage_product(Request $request) {
        $search = $request->input('search');
        $products = Product::query()
            ->when($search, function ($query, $search) {
                $query->where('name', 'like', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->get();
        return view('products', compact('products', 'search'));
    }

    // 3. Show Edit Form
    public function product_edit($product_id){
        $product = Product::where('product_id', $product_id)->firstOrFail();
        return view('edit_product', compact('product'));
    }

    // 4. Update Product (FIXED IMAGE PATH)
    public function product_update(Request $request, $product_id){
        $product = Product::where('product_id', $product_id)->firstOrFail();

        $request->validate([
            'name' => 'required|string|max:255',
            'cat' => 'required|string|max:255',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('picture')) {
            // Delete old image
            if ($product->picture_id && Storage::disk('public')->exists($product->picture_id)) {
                Storage::disk('public')->delete($product->picture_id);
            }

            // Upload new image
            $file = $request->file('picture');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('product_image', $fileName, 'public');
            
            // FIX: Save full path 'product_image/filename.jpg'
            $product->picture_id = 'product_image/' . $fileName;
        }

        $product->update([
            'name' => $request->name,
            'cat' => $request->cat,
            'qty' => $request->qty,
            'price' => $request->price,
            'picture_id' => $product->picture_id,
        ]);

        return redirect()->route('product.list')->with('success', 'Product updated successfully!');
    }

    // 5. Delete Product
    public function product_delete($product_id) {
        $product = Product::where('product_id', $product_id)->firstOrFail();

        if ($product->picture_id && Storage::disk('public')->exists($product->picture_id)) {
            Storage::disk('public')->delete($product->picture_id);
        }

        $product->delete();
        return redirect()->route('product.list')->with('success', 'Product deleted successfully!');
    }

    // 6. Download PDF
    public function downloadPDF(){
        $products = Product::all();
        $pdf = Pdf::loadView('pdf', compact('products'))->setPaper('letter', 'portrait');
        return $pdf->download('Product_List.pdf');
    }

    // 7. Show Add Form
    public function product_create() {
        $lastProduct = Product::orderBy('created_at', 'desc')->first();
        if (!$lastProduct) {
            $nextId = 'PROD001';
        } else {
            $lastId = $lastProduct->product_id;
            $number = (int) substr($lastId, 4);
            $nextId = 'PROD' . str_pad($number + 1, 3, '0', STR_PAD_LEFT);
        }
        return view('add_product', ['nextId' => $nextId]);
    }

    // 8. Save Product (FIXED IMAGE PATH)
    public function product_save(Request $request) {
        $request->validate([
            'product_id' => 'required|string|unique:products,product_id', 
            'name' => 'required|string|max:255',
            'cat' => 'required|string|max:255',
            'qty' => 'required|integer|min:1',
            'price' => 'required|numeric|min:0',
            'picture' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('picture')) {
            $file = $request->file('picture');
            $fileName = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();
            $file->storeAs('product_image', $fileName, 'public');
            
            // FIX: Save full path 'product_image/filename.jpg'
            $imagePath = 'product_image/' . $fileName;
        }

        Product::create([
            'product_id' => $request->product_id,
            'name' => $request->name,
            'cat' => $request->cat,
            'qty' => $request->qty,
            'price' => $request->price,
            'picture_id' => $imagePath,
        ]);

        return redirect()->route('product.list')->with('success', 'Product added successfully!');
    }
}