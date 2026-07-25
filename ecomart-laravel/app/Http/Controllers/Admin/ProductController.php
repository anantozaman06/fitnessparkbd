<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category');
        
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }
        
        if ($request->has('category')) {
            $query->where('category_id', $request->category);
        }
        
        if ($request->has('status')) {
            $query->where('is_active', $request->status === 'active');
        }
        
        $products = $query->latest()->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'images.*' => 'image|max:2048',
            'is_featured' => 'boolean',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);
        
        $product = new Product($validated);
        $product->sku = 'PRD-' . strtoupper(uniqid());
        $product->is_active = true;
        
        if ($request->hasFile('images')) {
            $images = [];
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
            $product->images = json_encode($images);
        }
        
        $product->save();
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Product created successfully!');
    }

    public function show($id)
    {
        $product = Product::with(['category', 'reviews'])->findOrFail($id);
        return view('admin.products.show', compact('product'));
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $categories = \App\Models\Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'cost_price' => 'nullable|numeric|min:0',
            'category_id' => 'required|exists:categories,id',
            'stock' => 'required|integer|min:0',
            'images.*' => 'image|max:2048',
            'is_featured' => 'boolean',
            'discount' => 'nullable|numeric|min:0|max:100',
        ]);
        
        $product->update($validated);
        
        if ($request->hasFile('images')) {
            $images = json_decode($product->images, true) ?? [];
            
            foreach ($request->file('images') as $image) {
                $path = $image->store('products', 'public');
                $images[] = $path;
            }
            
            $product->images = json_encode($images);
            $product->save();
        }
        
        return redirect()->route('admin.products.show', $id)
            ->with('success', 'Product updated successfully!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        
        return redirect()->route('admin.products.index')
            ->with('success', 'Product deleted successfully!');
    }

    public function bulkUpload(Request $request)
    {
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048'
        ]);
        
        $file = $request->file('csv_file');
        $path = $file->getRealPath();
        $data = array_map('str_getcsv', file($path));
        
        // Skip header row
        array_shift($data);
        
        $successCount = 0;
        $failedCount = 0;
        
        foreach ($data as $row) {
            try {
                Product::create([
                    'name' => $row[0],
                    'description' => $row[1] ?? null,
                    'price' => $row[2],
                    'cost_price' => $row[3] ?? null,
                    'category_id' => $row[4],
                    'stock' => $row[5],
                    'sku' => 'PRD-' . strtoupper(uniqid()),
                    'is_active' => true
                ]);
                $successCount++;
            } catch (\Exception $e) {
                $failedCount++;
            }
        }
        
        return back()->with([
            'success' => "Bulk upload completed: {$successCount} successful, {$failedCount} failed"
        ]);
    }

    public function toggleStatus($id)
    {
        $product = Product::findOrFail($id);
        $product->update(['is_active' => !$product->is_active]);
        
        return back()->with('success', 'Product status updated!');
    }
}
