<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->orderBy('Name')->get();

        // Ensure every product has a barcode (for older rows / sale scan)
        foreach ($products as $product) {
            if (! $product->Barcode) {
                $product->ensureBarcode();
            }
        }

        return view('product.index', compact('products'));
    }

    public function create()
    {
        $this->authorizeManage();

        $categories = Category::orderBy('Name')->get();

        return view('product.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->authorizeManage();

        $validated = $request->validate([
            'Name' => 'required|string|max:255',
            'Qty' => 'required|integer|min:0',
            'Category' => 'required|exists:tblCategory,ID',
            'Price' => 'required|numeric|min:0',
            'Imgae' => 'nullable|image|max:4096',
            'Barcode' => 'nullable|string|max:32|unique:tblProduct,Barcode',
        ]);

        $category = Category::findOrFail($validated['Category']);
        $folder = public_path('img/'.$category->Name);
        if (! is_dir($folder)) {
            mkdir($folder, 0755, true);
        }

        $imageName = null;
        if ($request->hasFile('Imgae')) {
            $imageName = time().'.'.$request->file('Imgae')->extension();
            $request->file('Imgae')->move($folder, $imageName);
        }

        $product = Product::create([
            'Name' => $validated['Name'],
            'Qty' => $validated['Qty'],
            'Category' => $validated['Category'],
            'Price' => $validated['Price'],
            'Imgae' => $imageName,
            'Barcode' => $validated['Barcode'] ?? null,
        ]);

        if (empty($product->Barcode)) {
            $product->ensureBarcode();
        }

        // Log initial stock if qty > 0
        if ($product->Qty > 0) {
            Stock::create([
                'ProductName' => $product->Name,
                'Qty' => $product->Qty,
                'Date' => now()->toDateString(),
                'AddedByName' => Auth::user()->name,
            ]);
        }

        return redirect()->route('product.index')
            ->with('success', 'Product created successfully.');
    }

    public function show(Product $product)
    {
        $product->load('category');
        $product->ensureBarcode();

        return view('product.show', compact('product'));
    }

    public function edit(Product $product)
    {
        $this->authorizeManage();

        $categories = Category::orderBy('Name')->get();
        $product->ensureBarcode();

        return view('product.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->authorizeManage();

        $validated = $request->validate([
            'Name' => 'required|string|max:255',
            'Qty' => 'required|integer|min:0',
            'Category' => 'required|exists:tblCategory,ID',
            'Price' => 'required|numeric|min:0',
            'Imgae' => 'nullable|image|max:4096',
            'Barcode' => 'nullable|string|max:32|unique:tblProduct,Barcode,'.$product->ID.',ID',
        ]);

        $oldCategory = $product->category;
        $newCategory = Category::findOrFail($validated['Category']);
        $newFolder = public_path('img/'.$newCategory->Name);
        if (! is_dir($newFolder)) {
            mkdir($newFolder, 0755, true);
        }

        $imageName = $product->Imgae;

        if ($request->hasFile('Imgae')) {
            // Delete old image
            if ($product->Imgae && $oldCategory) {
                $oldPath = public_path('img/'.$oldCategory->Name.'/'.$product->Imgae);
                if (File::exists($oldPath)) {
                    File::delete($oldPath);
                }
            }

            $imageName = time().'.'.$request->file('Imgae')->extension();
            $request->file('Imgae')->move($newFolder, $imageName);
        } elseif ($oldCategory && $oldCategory->ID !== $newCategory->ID && $product->Imgae) {
            // Move image if category changed
            $oldPath = public_path('img/'.$oldCategory->Name.'/'.$product->Imgae);
            $newPath = $newFolder.'/'.$product->Imgae;
            if (File::exists($oldPath)) {
                File::move($oldPath, $newPath);
            }
        }

        $product->update([
            'Name' => $validated['Name'],
            'Qty' => $validated['Qty'],
            'Category' => $validated['Category'],
            'Price' => $validated['Price'],
            'Imgae' => $imageName,
            'Barcode' => $validated['Barcode'] ?: $product->Barcode ?: Product::makeBarcodeForId($product->ID),
        ]);

        return redirect()->route('product.index')
            ->with('success', 'Product updated successfully.');
    }

    public function destroy(Product $product)
    {
        $this->authorizeManage();

        if ($product->Imgae && $product->category) {
            $path = public_path('img/'.$product->category->Name.'/'.$product->Imgae);
            if (File::exists($path)) {
                File::delete($path);
            }
        }

        $product->delete();

        return redirect()->route('product.index')
            ->with('success', 'Product deleted successfully.');
    }

    private function authorizeManage(): void
    {
        if (! Auth::user()?->hasLevel(['admin', 'manager'])) {
            abort(403, 'You do not have permission to manage products.');
        }
    }
}
